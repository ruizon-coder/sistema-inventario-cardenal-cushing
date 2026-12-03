
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1649b5">

    <title>Iniciar sesión | Colegio Cardenal Cushing</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1955e9;
            --primary-dark: #123e9d;
            --navy: #142c53;
            --muted: #71809a;
            --border: #e0e8f4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f6fc;
            color: var(--navy);
        }

        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 24px;
        }

        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 1050px;
            min-height: 590px;
            background: #fff;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(23, 55, 110, .12);
            animation: appear .65s ease both;
        }

        /* PANEL INSTITUCIONAL */

        .login-brand {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            background: linear-gradient(
                145deg,
                #103b93 0%,
                #1954c4 55%,
                #2872f1 100%
            );
            color: white;
            overflow: hidden;
        }

        .login-brand::before {
            content: "";
            position: absolute;
            width: 370px;
            height: 370px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -170px;
            top: -150px;
        }

        .login-brand::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            left: -140px;
            bottom: -140px;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-logo-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: white;
            border-radius: 18px;
            margin-bottom: 50px;
            max-width: 100%;
        }

        .brand-logo {
            display: block;
            width: 235px;
            max-width: 100%;
            height: auto;
        }

        .brand-label {
            display: inline-block;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
            color: #c9ddff;
            margin-bottom: 20px;
        }

        .brand-title {
            font-size: clamp(29px, 3vw, 41px);
            font-weight: 750;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .brand-description {
            font-size: 15px;
            color: #dce9ff;
            line-height: 1.8;
            max-width: 360px;
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            color: #c4d8ff;
            font-size: 12px;
        }

        /* PANEL DEL FORMULARIO */

        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 55px;
        }

        .login-form-content {
            width: 100%;
            max-width: 370px;
        }

        .welcome-label {
            display: inline-block;
            color: var(--primary);
            background: #edf3ff;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .login-title {
            font-size: 31px;
            font-weight: 750;
            letter-spacing: -.7px;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 34px;
        }

        .form-label {
            color: #344a6a;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            min-height: 53px;
            padding: 13px 16px;
            background: #f8faff;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 15px;
            color: var(--navy);
            transition: .2s ease;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(25,85,233,.09);
        }

        .form-control::placeholder {
            color: #9ba8bc;
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--primary);
            font-size: 12px;
            font-weight: 650;
            padding: 9px;
            cursor: pointer;
        }

        .login-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 54px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 650;
            transition: .25s ease;
            margin-top: 28px;
        }

        .login-button:hover {
            background: #1245c5;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(25,85,233,.22);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:disabled {
            opacity: .7;
            cursor: wait;
        }

        .login-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 26px;
            color: #8a98ad;
            font-size: 12px;
            text-align: center;
        }

        .login-alert {
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* TABLETS */

        @media (max-width: 900px) {
            .login-container {
                grid-template-columns: 1fr 1fr;
            }

            .login-brand {
                padding: 32px;
            }

            .login-form-panel {
                padding: 35px;
            }

            .brand-logo {
                width: 190px;
            }
        }

        /* CELULARES */

        @media (max-width: 700px) {
            .login-wrapper {
                padding: 15px;
            }

            .login-container {
                grid-template-columns: 1fr;
                min-height: auto;
                max-width: 450px;
                border-radius: 20px;
            }

            .login-brand {
                padding: 26px;
                min-height: auto;
            }

            .brand-logo-box {
                padding: 10px 14px;
                margin-bottom: 16px;
                border-radius: 12px;
            }

            .brand-logo {
                width: 170px;
            }

            .brand-label {
                margin-bottom: 8px;
                font-size: 10px;
            }

            .brand-title {
                font-size: 23px;
                margin-bottom: 8px;
            }

            .brand-description {
                font-size: 12px;
                line-height: 1.5;
                margin-bottom: 0;
            }

            .brand-footer {
                display: none;
            }

            .login-form-panel {
                padding: 30px 25px 35px;
            }

            .login-title {
                font-size: 26px;
            }

            .login-subtitle {
                margin-bottom: 25px;
            }
        }

        @media (max-width: 380px) {
            .login-wrapper {
                padding: 10px;
            }

            .login-brand {
                padding: 20px;
            }

            .login-form-panel {
                padding: 25px 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-container {
                animation: none;
            }

            .login-button,
            .form-control {
                transition: none;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <main class="login-container">

        <!-- PANEL INSTITUCIONAL -->

        <section class="login-brand">

            <div class="brand-content">

                <div class="brand-logo-box">
                    <img
                        src="{{ asset('images/cardenal-logo.png') }}"
                        alt="Colegio Cardenal Cushing"
                        class="brand-logo"
                    >
                </div>

                <div>
                    <span class="brand-label">
                        PLATAFORMA INSTITUCIONAL
                    </span>

                    <h1 class="brand-title">
                        Bienvenido a<br>
                        nuestro sistema
                    </h1>

                    <p class="brand-description">
                        Una plataforma diseñada para facilitar
                        la organización, administración y
                        seguimiento de los recursos del
                        Colegio Cardenal Cushing.
                    </p>
                </div>

            </div>

            <div class="brand-footer">
                © {{ date('Y') }} Colegio Cardenal Cushing.
                Todos los derechos reservados.
            </div>

        </section>

        <!-- FORMULARIO DE ACCESO -->

        <section class="login-form-panel">

            <div class="login-form-content">

                <span class="welcome-label">
                    ACCESO SEGURO
                </span>

                <h2 class="login-title">
                    Iniciar sesión
                </h2>

                <p class="login-subtitle">
                    Ingresá tus credenciales para acceder
                    a la plataforma institucional.
                </p>

                @if ($errors->any())
                    <div
                        class="alert alert-danger login-alert"
                        role="alert"
                    >
                        {{ $errors->first() }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    id="loginForm"
                >

                    @csrf

                    <div class="mb-4">

                        <label for="ci" class="form-label">
                            Carnet de identidad
                        </label>

                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="ci"
                                name="ci"
                                class="form-control @error('ci') is-invalid @enderror"
                                value="{{ old('ci') }}"
                                placeholder="Ingresá tu carnet de identidad"
                                autocomplete="username"
                                inputmode="numeric"
                                required
                                autofocus
                            >
                        </div>

                    </div>

                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Contraseña
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control password-input @error('password') is-invalid @enderror"
                                placeholder="Ingresá tu contraseña"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Mostrar contraseña"
                                aria-pressed="false"
                            >
                                Mostrar
                            </button>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="login-button"
                        id="loginButton"
                    >
                        <span id="buttonText">
                            Ingresar al sistema
                        </span>
                        <span aria-hidden="true">→</span>
                    </button>

                </form>

                <div class="login-security">
                    <span aria-hidden="true">🔒</span>
                    Acceso exclusivo para personal autorizado
                </div>

            </div>

        </section>

    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        const form = document.getElementById('loginForm');
        const button = document.getElementById('loginButton');
        const buttonText = document.getElementById('buttonText');

        toggle.addEventListener('click', function () {

            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';

            toggle.textContent = isHidden
                ? 'Ocultar'
                : 'Mostrar';

            toggle.setAttribute(
                'aria-label',
                isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );

            toggle.setAttribute(
                'aria-pressed',
                String(isHidden)
            );

        });

        form.addEventListener('submit', function () {

            if (!form.checkValidity()) {
                return;
            }

            button.disabled = true;
            buttonText.textContent = 'Ingresando...';

        });

    });
</script>

</body>
</html>
