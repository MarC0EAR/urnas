<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'IEELIGE') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
        <!-- Fonts -->

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

        <!-- Neo-Brutalismo CSS -->
        <link rel="stylesheet" href="{{ asset('css/neo-brutalismo.css') }}">

        <!-- Variables Institucionales Oficiales (Pantone) -->
        <style>
            :root {
                --iee-purple: #C126B8;      /* Pantone Purple C */
                --iee-purple-light: rgba(193, 38, 184, 0.08); /* Variante suave para fondos */
                --iee-purple-hover: #9e1d96;  /* Variante oscura para estados hover */
                
                --iee-gold: #DFC9A2;        /* Pantone 468 C */
                --iee-gold-light: rgba(223, 201, 162, 0.25); /* Variante dorada translúcida */
                
                --iee-black: #10181F;       /* Pantone Black 6C */
                --bg-light: #fbfbfb;
            }
            
            /* Patrón de fondo usando el dorado institucional */
            .bg-pattern {
                background-image: radial-gradient(var(--iee-gold) 1.5px, transparent 1.5px);
                background-size: 24px 24px;
                background-color: var(--bg-light);
            }
        </style>

        <!-- Scripts Tailwind -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-calibri text-[var(--iee-black)] antialiased bg-pattern">
        {{ $slot }}
    </body>
</html>