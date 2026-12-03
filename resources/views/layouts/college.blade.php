
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1748b5">

    <title>@yield('title', 'Inventario') · Cardenal Cushing</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/college.css') }}" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 285px;
            --sidebar-blue: #1747a5;
            --sidebar-light: #2464e5;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: #f4f7fd;
            overflow-x: hidden;
        }

        .app-shell {
            display: block;
            min-height: 100vh;
        }

        /* BARRA LATERAL */

        #collegeSidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            z-index: 1050;
            overflow: hidden;
            background: linear-gradient(
                180deg,
                #17449d 0%,
                #1955c1 55%,
                #2469ed 100%
            );
            color: #fff;
            transition: transform .25s ease;
        }

        #collegeSidebar .sidebar-inner {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            min-height: 0;
            padding: 24px 15px 18px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #ffffff55 transparent;
        }

        #collegeSidebar .sidebar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 28px;
        }

        #collegeSidebar .sidebar-logo-link {
            display: block;
            min-width: 0;
            flex: 1;
        }

        #collegeSidebar .brand {
            display: block;
            width: 100%;
            max-width: 225px;
            height: auto;
            object-fit: contain;
        }

        #collegeSidebar .sidebar-caption {
            margin: 0 10px 12px;
            color: #c2d7ff;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 2px;
        }

        #collegeSidebar .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
            width: 100%;
        }

        #collegeSidebar .sidebar-nav a,
        #collegeSidebar .menu-parent {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 49px;
            gap: 13px;
            padding: 12px 15px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: background .2s ease;
        }

        #collegeSidebar .sidebar-nav a:hover,
        #collegeSidebar .menu-parent:hover {
            background: rgba(255,255,255,.13);
        }

        #collegeSidebar .sidebar-nav a.active,
        #collegeSidebar .menu-parent.active {
            background: rgba(255,255,255,.18);
            box-shadow: inset 3px 0 0 #fff;
        }

        #collegeSidebar .menu-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 22px;
            width: 22px;
            font-size: 18px;
            line-height: 1;
        }

        #collegeSidebar .menu-text {
            flex: 1;
            min-width: 0;
        }

        #collegeSidebar .menu-arrow {
            width: 9px;
            height: 9px;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(45deg);
            transition: transform .2s ease;
            margin-right: 5px;
            margin-top: -4px;
        }

        #collegeSidebar .menu-parent[aria-expanded="true"]
        .menu-arrow {
            transform: rotate(225deg);
            margin-top: 5px;
        }

        /* SUBMENÚ INVENTARIO */

        #collegeSidebar .submenu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 5px 0 9px 20px;
            padding-left: 13px;
            border-left: 1px solid rgba(255,255,255,.3);
        }

        #collegeSidebar .submenu[hidden] {
            display: none !important;
        }

        #collegeSidebar .submenu a {
            min-height: 43px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 9px;
        }

        #collegeSidebar .submenu a.active {
            background: rgba(255,255,255,.2);
            box-shadow: none;
            font-weight: 700;
        }

        #collegeSidebar .submenu .menu-icon {
            flex-basis: 18px;
            width: 18px;
            font-size: 15px;
        }

        /* CERRAR SESIÓN */

        #collegeSidebar .sidebar-logout {
            margin-top: auto;
            padding-top: 30px;
        }

        #collegeSidebar .sidebar-logout button {
            min-height: 44px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.45);
            color: white;
            font-weight: 600;
            font-size: 13px;
            background: rgba(255,255,255,.05);
        }

        #collegeSidebar .sidebar-logout button:hover {
            background: rgba(255,255,255,.17);
        }

        #collegeSidebar .sidebar-close {
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 10px;
            color: white;
            font-size: 20px;
        }

        /* CONTENIDO PRINCIPAL */

        .app-shell > .main-content {
            display: block;
            width: auto;
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 28px clamp(16px, 3vw, 42px);
            background: #f4f7fd;
            overflow-x: clip;
        }

        .app-shell .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 27px;
        }

        .app-shell .page-subtitle {
            color: #7184a3;
            font-size: 12px;
        }

        .app-shell .page-title {
            color: #142c52;
            font-size: clamp(23px, 3vw, 33px);
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .app-shell .user-pill {
            display: inline-block;
            max-width: 100%;
            padding: 10px 15px;
            border-radius: 50px;
            background: #e7efff;
            color: #1747a5;
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .app-shell .page-content {
            width: 100%;
            min-width: 0;
        }

        .app-shell .page-content .card {
            max-width: 100%;
        }

        .app-shell .page-content img {
            max-width: 100%;
        }

        .sidebar-overlay {
            display: none;
        }

        .menu-toggle {
            background: #e8efff;
            color: #1747a5;
            border: 0;
            border-radius: 11px;
            width: 43px;
            height: 43px;
            font-size: 22px;
            flex-shrink: 0;
        }

        /* RESPONSIVE */

        @media (max-width: 991.98px) {

            #collegeSidebar {
                width: min(310px, 86vw);
                transform: translateX(-100%);
            }

            body.sidebar-open #collegeSidebar {
                transform: translateX(0);
            }

            .app-shell > .main-content {
                margin-left: 0;
                width: 100%;
                padding: 18px 15px;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(10,25,55,.55);
                z-index: 1040;
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }

        @media (max-width: 575.98px) {

            .app-shell > .main-content {
                padding: 16px 12px;
            }

            .app-shell .page-header {
                align-items: flex-start;
                gap: 10px;
            }

            .app-shell .page-title {
                font-size: 25px;
            }

            .app-shell .user-pill {
                font-size: 11px;
                padding: 8px 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #collegeSidebar,
            #collegeSidebar .menu-arrow {
                transition: none;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <aside id="collegeSidebar"
           class="sidebar"
           aria-label="Menú principal">

        <div class="sidebar-inner">

            <div class="sidebar-top">

                <a href="{{ route('dashboard') }}"
                   class="sidebar-logo-link">

                    <img
                        class="brand"
                        src="{{ asset('images/cardenal-logo.png') }}"
                        alt="Colegio Cardenal Cushing"
                    >

                </a>

                <button
                    type="button"
                    class="btn sidebar-close d-lg-none"
                    data-close-sidebar
                    aria-label="Cerrar menú">
                    &times;
                </button>

            </div>

            <p class="sidebar-caption">
                PANEL DE CONTROL
            </p>

            <nav class="sidebar-nav"
                 aria-label="Navegación">

                <!-- DASHBOARD -->

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <span class="menu-icon">⌂</span>
                    <span class="menu-text">Dashboard</span>

                </a>

                <!-- INVENTARIO DESPLEGABLE -->

                @php
                    $inventoryActive = request()->routeIs(
                        'inventario.*',
                        'reportes.*',
                        'ubicaciones.*'
                    );
                @endphp

                <button
                    type="button"
                    class="menu-parent {{ $inventoryActive ? 'active' : '' }}"
                    id="inventoryToggle"
                    aria-expanded="{{ $inventoryActive ? 'true' : 'false' }}"
                    aria-controls="inventorySubmenu">

                    <span class="menu-icon">▤</span>

                    <span class="menu-text">
                        Inventario
                    </span>

                    <span class="menu-arrow"
                          aria-hidden="true"></span>

                </button>

                <div
                    class="submenu"
                    id="inventorySubmenu"
                    {{ $inventoryActive ? '' : 'hidden' }}>

                    <!-- VER INVENTARIO -->

                    <a
                        href="{{ route('inventario.index') }}"
                        class="{{ request()->routeIs('inventario.*') ? 'active' : '' }}">

                        <span class="menu-icon">▦</span>
                        <span class="menu-text">
                            Ver inventario
                        </span>

                    </a>

                    <!-- REPORTES -->

                    <a
                        href="{{ route('reportes.index') }}"
                        class="{{ request()->routeIs('reportes.index', 'reportes.show') ? 'active' : '' }}">

                        <span class="menu-icon">▣</span>
                        <span class="menu-text">
                            Reportes
                        </span>

                    </a>

                    <!-- NUEVO REPORTE -->

                    <a
                        href="{{ route('reportes.create') }}"
                        class="{{ request()->routeIs('reportes.create') ? 'active' : '' }}">

                        <span class="menu-icon">＋</span>
                        <span class="menu-text">
                            Nuevo reporte
                        </span>

                    </a>

                    <!-- UBICACIONES -->

                    @if(auth()->user()->isMaster())

                        <a
                            href="{{ route('ubicaciones.index') }}"
                            class="{{ request()->routeIs('ubicaciones.*') ? 'active' : '' }}">

                            <span class="menu-icon">⌖</span>
                            <span class="menu-text">
                                Ubicaciones
                            </span>

                        </a>

                    @endif

                    <!--
                        AGREGAR FUTUROS MÓDULOS AQUÍ.

                        Ejemplo:

                        <a href="/inventario/historial">
                            <span class="menu-icon">▤</span>
                            <span class="menu-text">
                                Historial
                            </span>
                        </a>

                        Crear primero la ruta correspondiente.
                    -->

                </div>

                <!-- USUARIOS -->

                @if(auth()->user()->isMaster())

                    <a
                        href="{{ route('usuarios.index') }}"
                        class="{{ request()->routeIs('usuarios.*') ? 'active' : '' }}">

                        <span class="menu-icon">♙</span>
                        <span class="menu-text">
                            Usuarios
                        </span>

                    </a>

                @endif

            </nav>

            <!-- CERRAR SESIÓN -->

            <form
                method="POST"
                action="{{ route('logout') }}"
                class="sidebar-logout">

                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-light w-100">

                    Cerrar sesión

                </button>

            </form>

        </div>

    </aside>

    <!-- FONDO OSCURO EN CELULARES -->

    <div
        class="sidebar-overlay"
        data-close-sidebar>
    </div>

    <!-- CONTENIDO -->

    <main class="main-content">

        <header class="page-header">

            <div class="d-flex align-items-center gap-3">

                <button
                    type="button"
                    class="btn menu-toggle d-lg-none"
                    data-open-sidebar
                    aria-label="Abrir menú">

                    ☰

                </button>

                <div class="min-w-0">

                    <p class="page-subtitle mb-1">
                        Colegio Cardenal Cushing
                    </p>

                    <h1 class="page-title mb-0">
                        @yield('title', 'Dashboard')
                    </h1>

                </div>

            </div>

            <span class="user-pill">

                {{ auth()->user()->name }}

                ·

                {{ auth()->user()->isMaster() ? 'Master' : 'Usuario' }}

            </span>

        </header>

        <!-- MENSAJES -->

        @if(session('ok'))

            <div class="alert alert-success" role="status">
                {{ session('ok') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger" role="alert">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- VISTAS DEL SISTEMA -->

        <div class="page-content">
            @yield('content')
        </div>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MENÚ INVENTARIO

    const inventoryToggle =
        document.getElementById('inventoryToggle');

    const inventorySubmenu =
        document.getElementById('inventorySubmenu');

    if (inventoryToggle && inventorySubmenu) {

        inventoryToggle.addEventListener('click', function () {

            const expanded =
                inventoryToggle.getAttribute('aria-expanded') === 'true';

            inventoryToggle.setAttribute(
                'aria-expanded',
                String(!expanded)
            );

            inventorySubmenu.hidden = expanded;

        });

    }

    // MENÚ RESPONSIVE

    const openButton =
        document.querySelector('[data-open-sidebar]');

    const closeButtons =
        document.querySelectorAll('[data-close-sidebar]');

    function openSidebar() {
        document.body.classList.add('sidebar-open');
    }

    function closeSidebar() {
        document.body.classList.remove('sidebar-open');
    }

    if (openButton) {
        openButton.addEventListener('click', openSidebar);
    }

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeSidebar);
    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeSidebar();
        }

    });

    document.querySelectorAll(
        '#collegeSidebar .sidebar-nav a'
    ).forEach(function (link) {

        link.addEventListener('click', closeSidebar);

    });

});
</script>

</body>
</html>