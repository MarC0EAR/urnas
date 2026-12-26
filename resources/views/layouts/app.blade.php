<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
        <!-- 1. BOOTSTRAP CSS (Necesario para las columnas y modales) -->
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
        
        <!-- 2. CSS NEO-BRUTALISTA OFICIAL IEE (Diseño, colores y sombras) -->
        <link rel="stylesheet" href="{{ asset('css/neo-brutalismo.css') }}">

        <!-- Scripts de Laravel (Tailwind y Alpine) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <!-- Aplicamos la tipografía oficial Calibri al cuerpo entero -->
    <body class="font-calibri antialiased">
        
        <!-- AQUÍ ESTÁ EL CAMBIO: Fondo conectado a tu variable CSS -->
        <div class="min-h-screen bg-[var(--bg-light)]">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- 3. BOOTSTRAP JS (Necesario para que las ventanas flotantes cierren y abran) -->
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
        <!-- SweetAlert2 Oficial -->
        <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
        <!-- Tu nuevo script global de alertas -->
        <script src="{{ asset('js/alertas.js') }}"></script>
    @include('partials.visor-pdf')
    </body>
</html>