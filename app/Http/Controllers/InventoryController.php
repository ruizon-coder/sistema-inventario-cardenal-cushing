<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Location;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        return view('inventory.index', [
            'rows' => $this->filteredQuery($search)->latest()->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $rows = $this->filteredQuery($search)->orderBy('name')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Inventario');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

        // Título y subtítulo
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'COLEGIO CARDENAL CUSHING · Inventario');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1657E8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);

        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', ($search !== '' ? 'Búsqueda: "' . $search . '"  ·  ' : 'Inventario completo  ·  ')
            . 'Generado el ' . now()->format('d/m/Y H:i'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '65758D']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Encabezados
        $headerRow = 4;
        $sheet->fromArray(['N.º', 'Ítem', 'Descripción', 'Ubicación', 'Cantidad'], null, 'A' . $headerRow);
        $sheet->getStyle("A{$headerRow}:E{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '17315B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(22);

        // Datos
        $r = $headerRow + 1;
        foreach ($rows as $i => $row) {
            $sheet->fromArray([
                $i + 1,
                $row->name,
                $row->description ?? '',
                $this->locationLabel($row),
                (int) $row->quantity,
            ], null, 'A' . $r);
            if ($i % 2 === 1) {
                $sheet->getStyle("A{$r}:E{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F3F7FF');
            }
            $r++;
        }
        $lastData = $r - 1;

        if ($rows->isEmpty()) {
            $sheet->mergeCells("A{$r}:E{$r}");
            $sheet->setCellValue("A{$r}", 'No se encontraron ítems.');
            $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $lastData = $r;
            $r++;
        }

        // Total
        $sheet->mergeCells("A{$r}:D{$r}");
        $sheet->setCellValue("A{$r}", 'TOTAL DE UNIDADES (' . $rows->count() . ' ' . ($rows->count() === 1 ? 'ítem' : 'ítems') . ')');
        $sheet->setCellValue("E{$r}", (int) $rows->sum('quantity'));
        $sheet->getStyle("A{$r}:E{$r}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '17315B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DFE9FF']],
        ]);
        $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Bordes, alineación y anchos
        $sheet->getStyle("A{$headerRow}:E{$r}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('C9D6EA');
        $sheet->getStyle("A" . ($headerRow + 1) . ":E{$lastData}")->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle("A{$headerRow}:A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E{$headerRow}:E{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        foreach (['A' => 7, 'B' => 30, 'C' => 42, 'D' => 34, 'E' => 12] as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $sheet->freezePane('A' . ($headerRow + 1));
        if ($rows->isNotEmpty()) {
            $sheet->setAutoFilter("A{$headerRow}:E{$lastData}");
        }
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setFitToWidth(1)->setFitToHeight(0);

        $filename = $this->exportFilename($search) . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $rows = $this->filteredQuery($search)->orderBy('name')->get();

        $logo = null;
        $logoPath = public_path('images/cardenal-logo.png');
        if (is_file($logoPath)) {
            $logo = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        return Pdf::loadView('inventory.pdf', [
            'rows' => $rows,
            'search' => $search,
            'logo' => $logo,
            'locationLabel' => fn ($row) => $this->locationLabel($row),
        ])->setPaper('a4', 'portrait')->download($this->exportFilename($search) . '.pdf');
    }

    private function filteredQuery(string $search)
    {
        return InventoryItem::with('location')
            ->when($search !== '', function ($query) use ($search) {
                // Cada palabra debe aparecer en algún campo; "sillas" también encuentra "silla".
                foreach (preg_split('/\s+/u', $search) as $word) {
                    if (mb_strlen($word) > 3 && str_ends_with(mb_strtolower($word), 's')) {
                        $word = mb_substr($word, 0, -1);
                    }
                    $like = '%' . $word . '%';
                    $query->where(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhereHas('location', fn ($l) => $l->where('name', 'like', $like)->orWhere('place', 'like', $like));
                    });
                }
            });
    }

    private function locationLabel(InventoryItem $row): string
    {
        return ($row->location?->name ?? 'Sin ubicación')
            . ($row->location?->place ? ' — ' . $row->location->place : '');
    }

    private function exportFilename(string $search): string
    {
        $slug = $search !== '' ? '-' . Str::slug($search) : '';
        return 'inventario' . $slug . '-' . now()->format('Y-m-d');
    }

    public function create()
    {
        abort_unless(auth()->user()->isMaster(), 403);
        return view('inventory.form', [
            'row' => new InventoryItem(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isMaster(), 403);
        $data = $this->validated($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('inventory', 'public');
        }
        InventoryItem::create($data);
        return redirect()->route('inventario.index')->with('ok', 'Ítem creado.');
    }

    public function edit(InventoryItem $item)
    {
        abort_unless(auth()->user()->isMaster(), 403);
        return view('inventory.form', [
            'row' => $item,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, InventoryItem $item)
    {
        abort_unless(auth()->user()->isMaster(), 403);
        $data = $this->validated($request);
        $oldPhoto = $item->photo_path;
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('inventory', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $data['photo_path'] = null;
        }
        try {
            $item->update($data);
        } catch (\Throwable $e) {
            if (isset($data['photo_path']) && $data['photo_path'] !== $oldPhoto) {
                Storage::disk('public')->delete($data['photo_path']);
            }
            throw $e;
        }
        if ($oldPhoto && $oldPhoto !== $item->photo_path) {
            Storage::disk('public')->delete($oldPhoto);
        }
        return redirect()->route('inventario.index')->with('ok', 'Ítem actualizado.');
    }

    public function destroy(InventoryItem $item)
    {
        abort_unless(auth()->user()->isMaster(), 403);
        $oldPhoto = $item->photo_path;
        $item->delete();
        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }
        return back()->with('ok', 'Ítem eliminado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:0'],
            'location_id' => ['required', 'exists:locations,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['sometimes', 'boolean'],
        ]);
        unset($data['photo'], $data['remove_photo']);
        return $data;
    }
}
