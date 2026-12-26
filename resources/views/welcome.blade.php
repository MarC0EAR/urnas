<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- Bootstrap 5 CSS (Local) -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Bootstrap Icons (Local) -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

    <!-- CSS Global de Neo-Brutalismo -->
    <link rel="stylesheet" href="{{ asset('css/neo-brutalismo.css') }}">
    
    <!-- Alpine.js (Local - Necesario para el botón de ver contraseña) -->
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <!-- Pantalla de Selección -->
    <div class="container text-center main-wrapper">
        
        <!-- Contenedor del Logo -->
        <div class="logo-container">
            <img src="{{ asset('img/logo-ieelige.png') }}" alt="Logo IEE Aguascalientes" style="max-width: 300px; margin-bottom: 30px;">
            <h1 class="game-title">Selecionar Modo</h1> 
        </div>

        <!-- Alertas de Error (Por si el folio es incorrecto) -->
        @if (session('error'))
            <div class="alert alert-danger font-weight-bold mx-auto mb-4" style="max-width: 500px; border: 3px solid #000; box-shadow: 4px 4px 0px #000;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="row g-4 justify-content-center mt-2">
            
            <!-- Modo Administrador -->
            <div class="col-12 col-sm-10 col-md-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-game btn-admin w-100">
                        <i class="bi bi-person-fill-gear"></i>
                        <span>Administrador</span>
                    </a>
                @else
                    <button type="button" class="btn-game btn-admin w-100" data-bs-toggle="modal" data-bs-target="#loginModal" onclick="document.getElementById('destino').value = 'dashboard'">
                        <i class="bi bi-person-fill-gear"></i>
                        <span>Administrador</span>
                    </button>
                @endauth
            </div>

            <!-- Modo Votación -->
            <div class="col-12 col-sm-10 col-md-4">
                @auth
                    @if(Auth::user()->fk_user_type == 3)
                        <!-- Si es Rol 3 (Kiosco), lo manda directo a la sala de espera -->
                        <a href="{{ route('votacion.espera') }}" class="btn-game btn-vote w-100">
                            <i class="bi bi-box-arrow-in-down"></i>
                            <span>Iniciar Votación</span>
                        </a>
                    @else
                        <!-- Si es Administrador, lo manda al listado de urnas para gestionar -->
                        <a href="{{ route('votaciones.index') }}" class="btn-game btn-vote w-100">
                            <i class="bi bi-box-arrow-in-down"></i>
                            <span>Iniciar Votación</span>
                        </a>
                    @endif
                @else
                    <!-- Al dar clic sin sesión, ajustamos el destino a la ruta de espera por defecto -->
                    <button type="button" class="btn-game btn-vote w-100" data-bs-toggle="modal" data-bs-target="#loginModal" onclick="document.getElementById('destino').value = 'votacion.espera'">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Iniciar Votación</span>
                    </button>
                @endauth
            </div>

            <!-- Modo Consulta -->
            <div class="col-12 col-sm-10 col-md-4">
                @auth
                    <!-- Si ya está logueado, entra directo a la tabla de consultas -->
                    <a href="{{ route('quizzes.public_index') }}" class="btn-game btn-query w-100">
                        <i class="bi bi-search"></i>
                        <span>Iniciar Consulta</span>
                    </a>
                @else
                    <!-- Si no está logueado, pide login y luego redirige -->
                    <button type="button" class="btn-game btn-query w-100" data-bs-toggle="modal" data-bs-target="#loginModal" onclick="document.getElementById('destino').value = 'quizzes.public_index'">
                        <i class="bi bi-search"></i>
                        <span>Iniciar Consulta</span>
                    </button>
                @endauth
            </div>

        </div>
    </div>

    <!-- MODAL DE LOGIN -->
    @guest
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header">
                    <h5 class="modal-title neo-modal-title">
                        <i class="bi bi-shield-lock-fill me-2"></i> Inicio de Sesión
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    
                    @if (session('status'))
                        <div class="alert alert-success mb-4 text-sm font-weight-bold">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <input type="hidden" name="destino" id="destino" value="{{ old('destino', 'dashboard') }}">
                        
                        <div class="mb-4">
                            <label for="email" class="form-label neo-label">Correo<span class="text-danger fw-bold">*</span></label>
                            <input id="email" class="form-control neo-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                            @error('email')
                                <div class="text-danger mt-2" style="font-size: 0.85rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- CAMPO DE CONTRASEÑA CON BOTÓN DE VISIBILIDAD -->
                        <div class="mb-4" x-data="{ showPassword: false }">
                            <label for="password" class="form-label neo-label">Contraseña<span class="text-danger fw-bold">*</span></label>
                            <div class="position-relative">
                                <input id="password" class="form-control neo-input" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" style="padding-right: 2.5rem;">
                                
                                <button type="button" @click="showPassword = !showPassword" class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none text-muted" style="z-index: 10;">
                                    <i :class="showPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger mt-2" style="font-size: 0.85rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input id="remember_me" type="checkbox" class="form-check-input border-2 border-dark" name="remember" style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                            <label for="remember_me" class="form-check-label ms-2" style="font-weight: 600; cursor: pointer;">
                                {{ __('Recuerdame') }}
                            </label>
                        </div>

                        <div class="d-flex flex-column gap-3 mt-4">
                            <button type="submit" class="neo-btn-submit">
                                {{ __('Ingresar') }} <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>

                            @if (Route::has('password.request'))
                                <a class="text-center text-muted" href="{{ route('password.request') }}" style="font-size: 0.85rem; font-weight: 600; text-decoration: none;">
                                    {{ __('¿Olvidaste tu contraseña?') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endguest

    <!-- Bootstrap 5 JS Bundle (Local) -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Configuración para el script global -->
    <script>
        window.LaravelErrors = {
            hasLoginErrors: {{ $errors->any() ? 'true' : 'false' }}
        };
    </script>
    <!-- Script unificado global -->
    <script src="{{ asset('js/app-custom.js') }}"></script>

</body>
</html>