<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
    <style>
        @page { margin: 38px 42px 60px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #243550; }
        .header { border-bottom: 2px solid #1657e8; padding-bottom: 14px; margin-bottom: 20px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .logo { width: 58px; height: auto; }
        .school-name { font-size: 16px; font-weight: bold; color: #1657e8; }
        .school-subtitle { color: #65758d; font-size: 9px; margin-top: 4px; }
        .title { text-align: center; margin-bottom: 18px; }
        .title h1 { font-size: 18px; color: #17315b; margin: 0 0 6px; }
        .title p { color: #74839a; font-size: 9px; margin: 0; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th { background: #17315b; color: #fff; font-size: 9px; text-transform: uppercase;
                         letter-spacing: .5px; padding: 8px 6px; text-align: left; }
        table.items td { padding: 7px 6px; border-bottom: 1px solid #e4eaf3; vertical-align: top; }
        table.items tr.alt td { background: #f3f7ff; }
        .center { text-align: center !important; }
        .qty { font-weight: bold; color: #1657e8; }
        .total td { background: #dfe9ff; font-weight: bold; color: #17315b; border-top: 2px solid #1657e8; }
        .empty { text-align: center; color: #74839a; padding: 20px; }
        .footer { position: fixed; bottom: -40px; left: 0; right: 0; border-top: 1px solid #e4eaf3;
                  padding-top: 8px; text-align: center; color: #8a98aa; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                @if (!empty($logo))
                    <td style="width: 70px; vertical-align: middle;"><img src="{{ $logo }}" class="logo" alt="Logo"></td>
                @endif
                <td style="vertical-align: middle;">
                    <div class="school-name">COLEGIO CARDENAL CUSHING</div>
                    <div class="school-subtitle">Sistema de Control de Inventario</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title">
        <h1>{{ $search !== '' ? 'REPORTE DE INVENTARIO FILTRADO' : 'REPORTE DE INVENTARIO' }}</h1>
        <p>
            @if ($search !== '') Búsqueda: «{{ $search }}» · @endif
            {{ $rows->count() }} ítem(s) · Generado el {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="center" style="width: 6%;">N.º</th>
                <th style="width: 24%;">Ítem</th>
                <th style="width: 32%;">Descripción</th>
                <th style="width: 26%;">Ubicación</th>
                <th class="center" style="width: 12%;">Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr class="{{ $i % 2 ? 'alt' : '' }}">
                    <td class="center">{{ $i + 1 }}</td>
                    <td><strong>{{ $row->name }}</strong></td>
                    <td>{{ $row->description }}</td>
                    <td>{{ $locationLabel($row) }}</td>
                    <td class="center qty">{{ $row->quantity }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No se encontraron ítems.</td></tr>
            @endforelse
            <tr class="total">
                <td colspan="4" style="text-align: right;">TOTAL DE UNIDADES</td>
                <td class="center">{{ $rows->sum('quantity') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Colegio Cardenal Cushing · Sistema de Control de Inventario · Documento generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
