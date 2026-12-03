
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>
        Reporte de inventario #{{ $report->id }}
    </title>

    <style>
        @page {
            margin: 38px 42px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #243550;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #1657e8;
            padding-bottom: 18px;
            margin-bottom: 28px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-cell {
            width: 78px;
            vertical-align: middle;
        }

        .logo {
            width: 65px;
            height: auto;
        }

        .school-name {
            font-size: 17px;
            font-weight: bold;
            color: #1657e8;
            margin: 0;
        }

        .school-subtitle {
            color: #65758d;
            font-size: 10px;
            margin-top: 5px;
        }

        .document-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .document-title h1 {
            font-size: 20px;
            color: #17315b;
            margin-bottom: 8px;
        }

        .document-title p {
            color: #74839a;
            font-size: 10px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1657e8;
            margin: 25px 0 12px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            padding: 12px;
            border: 1px solid #e4eaf3;
            vertical-align: top;
            width: 50%;
        }

        .label {
            display: block;
            font-size: 9px;
            font-weight: bold;
            color: #71819a;
            margin-bottom: 7px;
        }

        .value {
            font-size: 11px;
            font-weight: bold;
            color: #243550;
        }

        .reason {
            background: #f3f7ff;
            border: 1px solid #dfe9ff;
            border-radius: 8px;
            padding: 17px;
            line-height: 1.8;
            margin-top: 10px;
        }

        .badge {
            color: #1657e8;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -12px;
            left: 0;
            right: 0;
            border-top: 1px solid #e4eaf3;
            padding-top: 12px;
            text-align: center;
            color: #8a98aa;
            font-size: 9px;
        }

        .signature {
            margin-top: 75px;
            text-align: center;
        }

        .signature-line {
            width: 220px;
            border-top: 1px solid #71819a;
            margin: 0 auto 10px;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <div class="header">

        <table class="header-table">
            <tr>

                <td class="logo-cell">

    @if(!empty($logo))
        <img
            src="{{ $logo }}"
            class="logo"
            alt="Logo Colegio Cardenal Cushing"
        >
    @endif

</td>

                <td style="vertical-align:middle;">

                    <div class="school-name">
                        COLEGIO CARDENAL CUSHING
                    </div>

                    <div class="school-subtitle">
                        Sistema de Control de Inventario
                    </div>

                </td>

            </tr>
        </table>

    </div>

    {{-- TÍTULO --}}
    <div class="document-title">

        <h1>
            REPORTE DE MOVIMIENTO
        </h1>

        <p>
            Documento N.º
            {{ str_pad($report->id, 5, '0', STR_PAD_LEFT) }}
        </p>

    </div>

    <div class="section-title">
        INFORMACIÓN DEL MOVIMIENTO
    </div>

    <table class="details">

        <tr>
            <td>
                <span class="label">
                    ÍTEM DEL INVENTARIO
                </span>

                <span class="value">
                    {{ $item->name ?? 'No disponible' }}
                </span>
            </td>

            <td>
                <span class="label">
                    TIPO DE MOVIMIENTO
                </span>

                <span class="value badge">
                    {{ strtoupper($report->type) }}
                </span>
            </td>
        </tr>

        <tr>
            <td>
                <span class="label">
                    CANTIDAD
                </span>

                <span class="value">
                    {{ $report->quantity }} unidades
                </span>
            </td>

            <td>
                <span class="label">
                    FECHA DE REGISTRO
                </span>

                <span class="value">
                    {{ \Carbon\Carbon::parse(
                        $report->created_at
                    )->format('d/m/Y H:i') }}
                </span>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <span class="label">
                    RESPONSABLE DEL MOVIMIENTO
                </span>

                <span class="value">
                    {{ $report->user->name ?? 'No disponible' }}
                </span>
            </td>
        </tr>

    </table>

    <div class="section-title">
        MOTIVO DEL MOVIMIENTO
    </div>

    <div class="reason">
        {{ $report->reason ?? 'Sin motivo registrado.' }}
    </div>

    <div class="signature">

        <div class="signature-line"></div>

        <strong>
            Responsable del inventario
        </strong>

    </div>

    <div class="footer">
        Colegio Cardenal Cushing
        · Sistema de Control de Inventario
        · Documento generado el
        {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
