<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryReportController extends Controller
{
    /**
     * Mostrar los reportes.
     *
     * Master: puede ver todos los reportes.
     * Usuario: solo puede ver sus propios reportes.
     */
    public function index(Request $request)
    {
        $reports = InventoryReport::with('user')
            ->when(
                ! $request->user()->isMaster(),
                function ($query) use ($request) {
                    $query->where(
                        'user_id',
                        $request->user()->id
                    );
                }
            )
            ->latest()
            ->paginate(15);

        return view(
            'reports.index',
            compact('reports')
        );
    }

    /**
     * Mostrar el formulario de nuevo reporte.
     */
    public function create()
    {
        $items = InventoryItem::with('location')
            ->orderBy('name')
            ->get();

        return view(
            'reports.create',
            compact('items')
        );
    }

    /**
     * Registrar una alta o baja de inventario.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'inventory_item_id' => [
                'required',
                'exists:inventory_items,id',
            ],

            'type' => [
                'required',
                'in:alta,baja',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'reason' => [
                'required',
                'string',
                'min:5',
                'max:3000',
            ],
        ]);

        $report = DB::transaction(function () use (
            $request,
            $data
        ) {
            // Bloquear el ítem durante la operación.
            $item = InventoryItem::with('location')
                ->lockForUpdate()
                ->findOrFail(
                    $data['inventory_item_id']
                );

            $previous = (int) $item->quantity;
            $amount = (int) $data['quantity'];

            // Evitar cantidades negativas.
            if (
                $data['type'] === 'baja'
                && $amount > $previous
            ) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'No se puede dar de baja más unidades que las disponibles.',
                ]);
            }

            // Calcular nuevas existencias.
            $newQuantity = $data['type'] === 'alta'
                ? $previous + $amount
                : $previous - $amount;

            // Evitar superar el límite permitido.
            if ($newQuantity > 4294967295) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'La cantidad resultante excede el máximo permitido.',
                ]);
            }

            // Actualizar inventario.
            $item->update([
                'quantity' => $newQuantity,
            ]);

            // Registrar el movimiento.
            return InventoryReport::create([
                'inventory_item_id' => $item->id,

                'user_id' => $request->user()->id,

                'item_name' => $item->name,

                'item_location' =>
                    $item->location?->name,

                'type' => $data['type'],

                'quantity' => $amount,

                'previous_quantity' => $previous,

                'new_quantity' => $newQuantity,

                'reason' => $data['reason'],
            ]);

        }, 3);

        return redirect()
            ->route('reportes.show', $report)
            ->with(
                'ok',
                'Reporte registrado y existencias actualizadas correctamente.'
            );
    }

    /**
     * Mostrar los detalles de un reporte.
     */
    public function show(
        Request $request,
        InventoryReport $reporte
    ) {
        $this->authorizeAccess(
            $request,
            $reporte
        );

        $reporte->load('user');

        return view('reports.show', [
            'report' => $reporte,
        ]);
    }

    /**
     * Descargar el reporte en formato PDF.
     */
    public function pdf(
        Request $request,
        InventoryReport $reporte
    ) {
        // Comprobar permisos.
        $this->authorizeAccess(
            $request,
            $reporte
        );

        // Cargar información del responsable.
        $reporte->load('user');

        // Comprobar que DomPDF esté instalado.
        if (! class_exists(Pdf::class)) {
            abort(
                500,
                'Instalá barryvdh/laravel-dompdf para generar PDF.'
            );
        }

        /*
         * LOGO DEL COLEGIO
         *
         * Ubicación:
         * public/images/logo-cardenal.png
         */

       $logoPath = public_path(
    'images/cardenal-logo.png'
);

        // Valor predeterminado.
        $logo = null;

        // Comprobar que exista el archivo.
        if (is_file($logoPath)) {

            // Leer la imagen.
            $contenido = file_get_contents(
                $logoPath
            );

            // Convertir a Base64 para DomPDF.
            if ($contenido !== false) {

                $logo = 'data:image/png;base64,'
                    . base64_encode($contenido);
            }
        }

        /*
         * CARGAR INFORMACIÓN DEL ÍTEM
         *
         * Se utiliza inventory_item_id,
         * que es la columna real de tu BD.
         */

        $item = InventoryItem::with('location')
            ->find($reporte->inventory_item_id);

        /*
         * GENERAR DOCUMENTO PDF
         */

        $pdf = Pdf::loadView(
            'reports.pdf',
            [
                'report' => $reporte,

                'item' => $item,

                'logo' => $logo,
            ]
        );

        // Configuración del documento.
        $pdf->setPaper(
            'a4',
            'portrait'
        );

        // Nombre del archivo descargado.
        $fileName = 'reporte-inventario-'
            . $reporte->id
            . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Controlar el acceso a los reportes.
     */
    private function authorizeAccess(
        Request $request,
        InventoryReport $report
    ): void {
        abort_unless(
            $request->user()->isMaster()
                || (int) $report->user_id
                    === (int) $request->user()->id,
            403
        );
    }
}
