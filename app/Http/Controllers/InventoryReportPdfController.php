<?php

namespace App\Http\Controllers;

use App\Models\InventoryReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class InventoryReportPdfController extends Controller
{
    public function download(InventoryReport $report)
    {
        // Solo el master o el autor pueden descargar.
        abort_unless(
            Auth::user()->role === 'master'
            || (int) $report->user_id === (int) Auth::id(),
            403
        );

        $report->load('user');

        // Detectar la relación con el ítem.
        $columns = Schema::getColumnListing(
            $report->getTable()
        );

        $itemId = null;

        foreach ([
            'inventory_item_id',
            'item_id',
            'inventory_id'
        ] as $column) {
            if (in_array($column, $columns)) {
                $itemId = $report->{$column};
                break;
            }
        }

        $item = $itemId
            ? \Illuminate\Support\Facades\DB::table(
                'inventory_items'
            )->where('id', $itemId)->first()
            : null;

        $logoPath = public_path(
            'images/logo-cardenal.png'
        );

        $logo = null;

        if (is_file($logoPath)) {
            $logo = 'data:image/png;base64,'
                . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView(
            'reports.pdf',
            compact('report', 'item', 'logo')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'reporte-inventario-' . $report->id . '.pdf'
        );
    }
}
