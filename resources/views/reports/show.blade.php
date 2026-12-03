
@extends('layouts.college')

@section('title', 'Reporte #' . $report->id)

@section('content')

<style>
    .report-page {
        width: 100%;
        min-width: 0;
        max-width: 1100px;
        margin: 0 auto;
    }

    .report-card {
        width: 100%;
        min-width: 0;
        background: #ffffff;
        border: 1px solid #e1e9f5;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 35px rgba(20, 57, 110, .05);
        animation: reportAppear .4s ease both;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .report-heading {
        min-width: 0;
    }

    .report-heading h2 {
        color: #142d55;
        font-size: clamp(20px, 3vw, 27px);
        font-weight: 750;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .report-heading p {
        color: #71819b;
        font-size: 14px;
        margin: 0;
    }

    .report-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #1955e9;
        color: #fff;
        padding: 12px 20px;
        border-radius: 11px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s ease;
    }

    .report-pdf:hover {
        background: #123fb5;
        color: #fff;
        transform: translateY(-2px);
    }

    .report-status {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
    }

    .report-status.alta {
        background: #e4f8ee;
        color: #15804c;
    }

    .report-status.baja {
        background: #fff0ed;
        color: #c64b36;
    }

    .report-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .report-field {
        min-width: 0;
        padding: 17px 18px;
        background: #f7f9fd;
        border: 1px solid #e5ebf5;
        border-radius: 12px;
    }

    .report-field-label {
        display: block;
        color: #637796;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .6px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .report-field-value {
        color: #172e50;
        font-size: 16px;
        font-weight: 550;
        line-height: 1.5;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .report-field.full {
        grid-column: 1 / -1;
    }

    .report-section-title {
        font-size: 17px;
        color: #173a70;
        font-weight: 700;
        margin: 28px 0 16px;
    }

    .report-reason {
        background: #f7f9fd;
        border: 1px solid #e5ebf5;
        border-radius: 12px;
        padding: 18px;
        color: #344762;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .report-footer {
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid #e8edf5;
    }

    .report-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        color: #244b8c;
        background: #f0f5ff;
        border: 1px solid #d9e5fa;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s ease;
    }

    .report-back:hover {
        background: #e0ebff;
        color: #17449d;
    }

    @keyframes reportAppear {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* TABLETS */
    @media (max-width: 767.98px) {
        .report-card {
            padding: 20px;
            border-radius: 16px;
        }

        .report-details {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        .report-header {
            align-items: stretch;
        }

        .report-pdf {
            width: 100%;
        }
    }

    /* CELULARES PEQUEÑOS */
    @media (max-width: 480px) {
        .report-page {
            width: 100%;
        }

        .report-card {
            padding: 14px;
            border-radius: 14px;
        }

        .report-field {
            padding: 14px;
        }

        .report-field-value {
            font-size: 15px;
        }

        .report-heading h2 {
            font-size: 20px;
        }

        .report-back {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .report-card {
            animation: none;
        }

        .report-pdf,
        .report-back {
            transition: none;
        }
    }
</style>

<div class="report-page">

    <section class="report-card">

        <div class="report-header">

            <div class="report-heading">
                <h2>
                    Detalle del movimiento #{{ $report->id }}
                </h2>

                <p>
                    Información del movimiento registrado
                </p>
            </div>

            <a
                href="{{ route('reportes.pdf', $report) }}"
                class="report-pdf"
            >
                <span>↓</span>
                Descargar PDF
            </a>

        </div>

        <div class="report-details">

            <div class="report-field">
                <span class="report-field-label">
                    Ítem del inventario
                </span>

                <div class="report-field-value">
                    {{ $report->item_name }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Ubicación
                </span>

                <div class="report-field-value">
                    {{ $report->item_location ?? 'Sin ubicación' }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Tipo de movimiento
                </span>

                <div class="report-field-value">
                    <span class="report-status {{ $report->type === 'alta' ? 'alta' : 'baja' }}">
                        {{ strtoupper($report->type) }}
                    </span>
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Cantidad movida
                </span>

                <div class="report-field-value">
                    {{ number_format($report->quantity, 0, ',', '.') }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Existencias anteriores
                </span>

                <div class="report-field-value">
                    {{ number_format($report->previous_quantity, 0, ',', '.') }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Existencias actuales
                </span>

                <div class="report-field-value">
                    {{ number_format($report->new_quantity, 0, ',', '.') }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Responsable
                </span>

                <div class="report-field-value">
                    {{ $report->user?->name ?? 'No disponible' }}
                </div>
            </div>

            <div class="report-field">
                <span class="report-field-label">
                    Carnet de identidad
                </span>

                <div class="report-field-value">
                    {{ $report->user?->ci ?? 'No disponible' }}
                </div>
            </div>

            <div class="report-field full">
                <span class="report-field-label">
                    Fecha y hora del movimiento
                </span>

                <div class="report-field-value">
                    {{ $report->created_at->format('d/m/Y H:i:s') }}
                </div>
            </div>

        </div>

        <h3 class="report-section-title">
            Motivo del movimiento
        </h3>

        <div class="report-reason">{{ $report->reason }}</div>

        <div class="report-footer">
            <a
                href="{{ route('reportes.index') }}"
                class="report-back"
            >
                ← Volver a reportes
            </a>
        </div>

    </section>

</div>

@endsection
