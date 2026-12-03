
@extends('layouts.college')

@section('title', 'Panel de control')

@section('content')

@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use Carbon\Carbon;

    $esMaster = auth()->user()->role === 'master';

    /*
    |--------------------------------------------------------------------------
    | DATOS GENERALES
    |--------------------------------------------------------------------------
    */

    $totalItems = DB::table('inventory_items')->count();

    $totalUnidades = DB::table('inventory_items')
        ->sum('quantity');

    $totalUbicaciones = DB::table('locations')->count();

    $totalUsuarios = $esMaster
        ? DB::table('users')->count()
        : 0;

    /*
    |--------------------------------------------------------------------------
    | REPORTES
    |--------------------------------------------------------------------------
    */

    $reportesQuery = function () use ($esMaster) {
        return DB::table('inventory_reports')
            ->when(!$esMaster, function ($query) {
                $query->where('user_id', auth()->id());
            });
    };

    $totalReportes = $reportesQuery()->count();

    $reportesAlta = $reportesQuery()
        ->where('type', 'alta')
        ->count();

    $reportesBaja = $reportesQuery()
        ->where('type', 'baja')
        ->count();

    /*
    |--------------------------------------------------------------------------
    | EXISTENCIAS BAJAS
    |--------------------------------------------------------------------------
    */

    $stockBajo = DB::table('inventory_items')
        ->where('quantity', '<=', 10)
        ->orderBy('quantity')
        ->limit(6)
        ->get();

    $totalStockBajo = DB::table('inventory_items')
        ->where('quantity', '<=', 10)
        ->count();

    /*
    |--------------------------------------------------------------------------
    | MOVIMIENTOS RECIENTES
    |--------------------------------------------------------------------------
    | Detectamos la columna real de relación con el inventario.
    | No suponemos que siempre se llama item_id.
    */

    $columnasReportes = Schema::getColumnListing(
        'inventory_reports'
    );

    $columnasItems = Schema::getColumnListing(
        'inventory_items'
    );

    $posiblesRelaciones = [
        'inventory_item_id',
        'item_id',
        'inventory_id'
    ];

    $columnaRelacion = null;

    foreach ($posiblesRelaciones as $columna) {
        if (in_array($columna, $columnasReportes)) {
            $columnaRelacion = $columna;
            break;
        }
    }

    $reportesRecientesQuery = $reportesQuery()
        ->leftJoin(
            'users',
            'inventory_reports.user_id',
            '=',
            'users.id'
        )
        ->select(
            'inventory_reports.*',
            'users.name as user_name'
        );

    if ($columnaRelacion !== null) {
        $reportesRecientesQuery->leftJoin(
            'inventory_items',
            'inventory_reports.' . $columnaRelacion,
            '=',
            'inventory_items.id'
        );

        $reportesRecientesQuery->addSelect(
            'inventory_items.name as item_name'
        );
    }

    $reportesRecientes = $reportesRecientesQuery
        ->orderByDesc('inventory_reports.created_at')
        ->limit(6)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | DATOS DEL GRÁFICO
    |--------------------------------------------------------------------------
    */

    $movimientosGrafico = [
        'altas' => $reportesAlta,
        'bajas' => $reportesBaja
    ];

    $fechaActual = Carbon::now()
        ->locale('es')
        ->translatedFormat('l, d \d\e F \d\e Y');
@endphp

<style>
    .cc-dashboard {
        --cc-primary: #1657e8;
        --cc-primary-dark: #1044b8;
        --cc-ink: #182e50;
        --cc-muted: #74839a;
        --cc-line: #e6ebf4;
        --cc-soft: #f4f7fd;
        color: var(--cc-ink);
        animation: ccFadeIn .5s ease both;
    }

    .cc-dashboard * {
        box-sizing: border-box;
    }

    .cc-dashboard .cc-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
            120deg,
            #123b9e 0%,
            #1657e8 65%,
            #3280ff 100%
        );
        border-radius: 22px;
        padding: 34px;
        color: #fff;
        margin-bottom: 25px;
    }

    .cc-dashboard .cc-hero::before,
    .cc-dashboard .cc-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .cc-dashboard .cc-hero::before {
        width: 300px;
        height: 300px;
        right: -100px;
        top: -190px;
        background: rgba(255,255,255,.09);
    }

    .cc-dashboard .cc-hero::after {
        width: 190px;
        height: 190px;
        right: 130px;
        bottom: -150px;
        border: 35px solid rgba(255,255,255,.06);
    }

    .cc-dashboard .cc-hero-content {
        position: relative;
        z-index: 1;
    }

    .cc-dashboard .cc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        margin-bottom: 17px;
    }

    .cc-dashboard .cc-hero h2 {
        font-size: clamp(23px, 3vw, 31px);
        font-weight: 800;
        letter-spacing: -.7px;
        margin-bottom: 10px;
    }

    .cc-dashboard .cc-hero p {
        color: rgba(255,255,255,.85);
        font-size: 14px;
        line-height: 1.7;
        max-width: 620px;
        margin-bottom: 0;
    }

    .cc-dashboard .cc-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 21px;
        font-size: 12px;
        color: rgba(255,255,255,.82);
        text-transform: capitalize;
    }

    .cc-dashboard .cc-stat {
        background: #fff;
        border: 1px solid var(--cc-line);
        border-radius: 18px;
        padding: 22px;
        height: 100%;
        transition: transform .25s, box-shadow .25s;
    }

    .cc-dashboard .cc-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(22,55,110,.08);
    }

    .cc-dashboard .cc-stat-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .cc-dashboard .cc-stat-label {
        color: var(--cc-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .cc-dashboard .cc-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        font-size: 21px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .cc-dashboard .cc-blue {
        background: #eaf1ff;
        color: #1657e8;
    }

    .cc-dashboard .cc-green {
        background: #e7f8ef;
        color: #15945b;
    }

    .cc-dashboard .cc-orange {
        background: #fff2e4;
        color: #d9831e;
    }

    .cc-dashboard .cc-purple {
        background: #f1eaff;
        color: #7952cc;
    }

    .cc-dashboard .cc-stat-number {
        font-size: clamp(25px, 3vw, 33px);
        font-weight: 800;
        letter-spacing: -.8px;
        margin-top: 16px;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .cc-dashboard .cc-stat-caption {
        color: var(--cc-muted);
        font-size: 12px;
        margin-top: 7px;
    }

    .cc-dashboard .cc-panel {
        background: #fff;
        border: 1px solid var(--cc-line);
        border-radius: 18px;
        padding: 24px;
        height: 100%;
        min-width: 0;
    }

    .cc-dashboard .cc-panel-title {
        font-size: 17px;
        font-weight: 750;
        color: var(--cc-ink);
        margin-bottom: 5px;
    }

    .cc-dashboard .cc-panel-subtitle {
        font-size: 12px;
        color: var(--cc-muted);
        margin-bottom: 0;
    }

    .cc-dashboard .cc-chart {
        position: relative;
        height: 255px;
        margin-top: 20px;
    }

    .cc-dashboard .cc-chart-empty {
        display: grid;
        place-items: center;
        height: 100%;
        text-align: center;
        color: var(--cc-muted);
        font-size: 13px;
    }

    .cc-dashboard .cc-legend {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 15px;
        font-size: 12px;
        color: var(--cc-muted);
    }

    .cc-dashboard .cc-legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 6px;
    }

    .cc-dashboard .cc-actions {
        display: grid;
        gap: 11px;
        margin-top: 22px;
    }

    .cc-dashboard .cc-action {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 15px;
        border: 1px solid var(--cc-line);
        border-radius: 13px;
        text-decoration: none;
        color: var(--cc-ink);
        font-size: 13px;
        font-weight: 650;
        transition: all .2s ease;
    }

    .cc-dashboard .cc-action:hover {
        background: #f1f6ff;
        border-color: #bfd2ff;
        color: var(--cc-primary);
        transform: translateX(3px);
    }

    .cc-dashboard .cc-action-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #edf3ff;
        color: var(--cc-primary);
        font-size: 19px;
        flex-shrink: 0;
    }

    .cc-dashboard .cc-action-arrow {
        margin-left: auto;
        color: #a6b2c5;
    }

    .cc-dashboard .cc-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cc-dashboard .cc-table th {
        padding: 14px 12px;
        border-bottom: 1px solid var(--cc-line);
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: var(--cc-muted);
        white-space: nowrap;
    }

    .cc-dashboard .cc-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f3f8;
        font-size: 13px;
        color: #34445e;
        vertical-align: middle;
    }

    .cc-dashboard .cc-table tr:last-child td {
        border-bottom: none;
    }

    .cc-dashboard .cc-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .cc-dashboard .cc-badge-green {
        background: #e5f7ed;
        color: #12864d;
    }

    .cc-dashboard .cc-badge-red {
        background: #ffe9e9;
        color: #d04444;
    }

    .cc-dashboard .cc-badge-yellow {
        background: #fff2df;
        color: #b66b14;
    }

    .cc-dashboard .cc-link {
        text-decoration: none;
        color: var(--cc-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .cc-dashboard .cc-link:hover {
        text-decoration: underline;
    }

    .cc-dashboard .cc-empty {
        padding: 30px 15px;
        text-align: center;
        color: var(--cc-muted);
        font-size: 13px;
    }

    .cc-dashboard .cc-footer {
        text-align: center;
        color: var(--cc-muted);
        font-size: 11px;
        padding: 25px 0 5px;
    }

    @keyframes ccFadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 767px) {
        .cc-dashboard .cc-hero {
            padding: 23px;
            border-radius: 17px;
        }

        .cc-dashboard .cc-stat {
            padding: 17px;
        }

        .cc-dashboard .cc-stat-icon {
            width: 39px;
            height: 39px;
            font-size: 18px;
        }

        .cc-dashboard .cc-panel {
            padding: 17px;
        }

        .cc-dashboard .cc-chart {
            height: 220px;
        }

        .cc-dashboard .cc-table {
            min-width: 580px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .cc-dashboard,
        .cc-dashboard .cc-stat,
        .cc-dashboard .cc-action {
            animation: none;
            transition: none;
        }
    }
</style>

<div class="cc-dashboard">

    {{-- BIENVENIDA --}}
    <section class="cc-hero">
        <div class="cc-hero-content">

            <div class="cc-eyebrow">
                <span>●</span>
                Colegio Cardenal Cushing
            </div>

            <h2>
                ¡Bienvenido, {{ auth()->user()->name }}!
            </h2>

            <p>
                @if($esMaster)
                    Supervisá el inventario institucional,
                    administrá los recursos y consultá
                    los movimientos registrados.
                @else
                    Consultá las existencias del colegio,
                    registrá altas y bajas y revisá
                    tus reportes de inventario.
                @endif
            </p>

            <div class="cc-date">
                {{ $fechaActual }}
            </div>

        </div>
    </section>

    {{-- TARJETAS DE ESTADÍSTICAS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="cc-stat">

                <div class="cc-stat-head">
                    <span class="cc-stat-label">
                        Ítems registrados
                    </span>

                    <span class="cc-stat-icon cc-blue">
                        ◈
                    </span>
                </div>

                <div class="cc-stat-number">
                    {{ number_format($totalItems) }}
                </div>

                <div class="cc-stat-caption">
                    Tipos de bienes registrados
                </div>

            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="cc-stat">

                <div class="cc-stat-head">
                    <span class="cc-stat-label">
                        Unidades disponibles
                    </span>

                    <span class="cc-stat-icon cc-green">
                        ▣
                    </span>
                </div>

                <div class="cc-stat-number">
                    {{ number_format($totalUnidades) }}
                </div>

                <div class="cc-stat-caption">
                    Existencias actuales
                </div>

            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="cc-stat">

                <div class="cc-stat-head">
                    <span class="cc-stat-label">
                        Ubicaciones
                    </span>

                    <span class="cc-stat-icon cc-purple">
                        ◉
                    </span>
                </div>

                <div class="cc-stat-number">
                    {{ number_format($totalUbicaciones) }}
                </div>

                <div class="cc-stat-caption">
                    Espacios del colegio
                </div>

            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="cc-stat">

                <div class="cc-stat-head">
                    <span class="cc-stat-label">
                        {{ $esMaster ? 'Reportes generales' : 'Mis reportes' }}
                    </span>

                    <span class="cc-stat-icon cc-orange">
                        ≡
                    </span>
                </div>

                <div class="cc-stat-number">
                    {{ number_format($totalReportes) }}
                </div>

                <div class="cc-stat-caption">
                    Movimientos registrados
                </div>

            </div>
        </div>

    </div>

    {{-- GRÁFICO Y ACCESOS RÁPIDOS --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-7">

            <div class="cc-panel">

                <h3 class="cc-panel-title">
                    Movimientos de inventario
                </h3>

                <p class="cc-panel-subtitle">
                    Distribución de altas y bajas registradas
                </p>

                <div class="cc-chart">

                    @if($reportesAlta + $reportesBaja > 0)
                        <canvas id="ccMovementChart"></canvas>
                    @else
                        <div class="cc-chart-empty">
                            Todavía no existen movimientos
                            para mostrar en el gráfico.
                        </div>
                    @endif

                </div>

                <div class="cc-legend">

                    <span>
                        <i class="cc-legend-dot"
                           style="background:#1657e8"></i>

                        Altas: {{ $reportesAlta }}
                    </span>

                    <span>
                        <i class="cc-legend-dot"
                           style="background:#f08b56"></i>

                        Bajas: {{ $reportesBaja }}
                    </span>

                </div>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="cc-panel">

                <h3 class="cc-panel-title">
                    Accesos rápidos
                </h3>

                <p class="cc-panel-subtitle">
                    Funciones principales del sistema
                </p>

                <div class="cc-actions">

                    @if(Route::has('reportes.create'))
                        <a href="{{ route('reportes.create') }}"
                           class="cc-action">

                            <span class="cc-action-icon">＋</span>

                            <span>Nuevo reporte</span>

                            <span class="cc-action-arrow">›</span>
                        </a>
                    @endif

                    @if(Route::has('inventario.index'))
                        <a href="{{ route('inventario.index') }}"
                           class="cc-action">

                            <span class="cc-action-icon">▣</span>

                            <span>Consultar inventario</span>

                            <span class="cc-action-arrow">›</span>
                        </a>
                    @endif

                    @if(Route::has('reportes.index'))
                        <a href="{{ route('reportes.index') }}"
                           class="cc-action">

                            <span class="cc-action-icon">≡</span>

                            <span>Ver reportes</span>

                            <span class="cc-action-arrow">›</span>
                        </a>
                    @endif

                    @if($esMaster)

                        @if(Route::has('ubicaciones.index'))
                            <a href="{{ route('ubicaciones.index') }}"
                               class="cc-action">

                                <span class="cc-action-icon">⌖</span>

                                <span>Administrar ubicaciones</span>

                                <span class="cc-action-arrow">›</span>
                            </a>
                        @endif

                        @if(Route::has('usuarios.index'))
                            <a href="{{ route('usuarios.index') }}"
                               class="cc-action">

                                <span class="cc-action-icon">♙</span>

                                <span>Administrar usuarios</span>

                                <span class="cc-action-arrow">›</span>
                            </a>
                        @endif

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- MOVIMIENTOS RECIENTES --}}
    <div class="row g-3 mb-4">

        <div class="col-12">

            <div class="cc-panel">

                <div class="d-flex justify-content-between
                            align-items-start gap-3 mb-3">

                    <div>
                        <h3 class="cc-panel-title">
                            Movimientos recientes
                        </h3>

                        <p class="cc-panel-subtitle">
                            Últimas operaciones del inventario
                        </p>
                    </div>

                    @if(Route::has('reportes.index'))
                        <a href="{{ route('reportes.index') }}"
                           class="cc-link">
                            Ver todos
                        </a>
                    @endif

                </div>

                <div class="table-responsive">

                    <table class="cc-table">

                        <thead>
                            <tr>
                                <th>Ítem</th>
                                <th>Movimiento</th>
                                <th>Cantidad</th>
                                <th>Responsable</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($reportesRecientes as $reporte)

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $reporte->item_name ?? 'No disponible' }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="cc-badge
                                            {{ $reporte->type === 'alta'
                                                ? 'cc-badge-green'
                                                : 'cc-badge-red' }}">

                                            {{ ucfirst($reporte->type) }}

                                        </span>
                                    </td>

                                    <td>
                                        {{ $reporte->quantity }}
                                    </td>

                                    <td>
                                        {{ $reporte->user_name ?? 'Usuario no disponible' }}
                                    </td>

                                    <td>
                                        {{ Carbon::parse(
                                            $reporte->created_at
                                        )->format('d/m/Y H:i') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">
                                        <div class="cc-empty">
                                            Todavía no hay movimientos registrados.
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- STOCK BAJO --}}
    <div class="row g-3">

        <div class="col-12">

            <div class="cc-panel">

                <div class="d-flex justify-content-between
                            align-items-start gap-3 mb-3">

                    <div>
                        <h3 class="cc-panel-title">
                            Control de existencias
                        </h3>

                        <p class="cc-panel-subtitle">
                            Ítems con 10 unidades o menos
                        </p>
                    </div>

                    <span class="cc-badge cc-badge-yellow">
                        {{ $totalStockBajo }} ítems
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="cc-table">

                        <thead>
                            <tr>
                                <th>Ítem</th>
                                <th>Existencias</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($stockBajo as $item)

                                <tr>

                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                    </td>

                                    <td>
                                        {{ number_format($item->quantity) }}
                                    </td>

                                    <td>

                                        @if($item->quantity == 0)

                                            <span class="cc-badge cc-badge-red">
                                                Agotado
                                            </span>

                                        @else

                                            <span class="cc-badge cc-badge-yellow">
                                                Stock bajo
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3">
                                        <div class="cc-empty">
                                            No hay ítems con pocas existencias.
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <div class="cc-footer">
        Colegio Cardenal Cushing · Sistema de Control de Inventario
        · {{ date('Y') }}
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const canvas = document.getElementById('ccMovementChart');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const altas = @json($reportesAlta);
        const bajas = @json($reportesBaja);

        new Chart(canvas, {
            type: 'doughnut',

            data: {
                labels: ['Altas', 'Bajas'],

                datasets: [{
                    data: [altas, bajas],

                    backgroundColor: [
                        '#1657e8',
                        '#f08b56'
                    ],

                    borderWidth: 0,
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#182e50',
                        padding: 12,
                        cornerRadius: 9
                    }
                }
            }
        });

    });
</script>

@endsection
