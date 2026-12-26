<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Padrón de Instituciones</title>
    <style>
        /* Estilos generales */
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; margin: 20px; }
        
        /* ----- Tabla del Encabezado (Logos y Título) ----- */
        .header-table { width: 100%; border-bottom: 3px solid #C126B8; padding-bottom: 15px; margin-bottom: 25px; border-collapse: collapse; }
        .header-table td { vertical-align: middle; border: none; }
        
        .logo-left { width: 20%; text-align: left; }
        .logo-right { width: 20%; text-align: right; }
        
        .header-title { text-align: center; width: 60%; }
        .header-title h1 { color: #C126B8; margin: 0; font-size: 22px; text-transform: uppercase; font-weight: bold; }
        .header-title p { margin: 5px 0 0 0; color: #666; font-size: 12px; font-weight: bold; }

        /* ----- Tabla de Datos ----- */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background-color: #C126B8; color: #ffffff; padding: 12px 10px; text-align: left; text-transform: uppercase; font-size: 10px; border: 1px solid #C126B8; }
        .data-table td { padding: 10px; border-bottom: 1px solid #ddd; border-left: 1px solid #ddd; border-right: 1px solid #ddd; vertical-align: middle; }
        .data-table tr:nth-child(even) { background-color: #f4f6f8; }
        
        /* Clase para centrar contenido */
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <!-- ENCABEZADO CON LOGOS -->
    <table class="header-table">
        <tr>
            <!-- Logo IEE Izquierda -->
            <td class="logo-left">
                <img src="{{ public_path('img/logo-iee.png') }}" width="130" alt="IEE Aguascalientes">
            </td>
            
            <!-- Título Central -->
            <td class="header-title">
                <h1>Instituciones</h1>
                <p>Sistema de Elecciones Escolares</p>
                <p style="font-weight: normal; margin-top: 5px;">Fecha de emisión: {{ date('d/m/Y') }}</p>
            </td>
            
            <!-- Logo IEElige Derecha -->
            <td class="logo-right">
                <img src="{{ public_path('img/logo-ieelige.png') }}" width="130" alt="IEElige">
            </td>
        </tr>
    </table>

    <!-- TABLA DE DATOS DE INSTITUCIONES -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center">Escudo</th>
                <th>Institución</th>
                <th>Dirección Completa</th>
                <th>Municipio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($instituciones as $inst)
            <tr>
                <!-- Escudo de la institución -->
                <td class="text-center" style="width: 12%;">
                    @php
                        // Obtenemos la ruta física de la imagen
                        $escudo = $inst->shield ?: 'default.png';
                        $rutaImagen = public_path('logos/' . $escudo);
                    @endphp
                    
                    <!-- Verificamos si la imagen realmente existe en el servidor para evitar errores en el PDF -->
                    @if(file_exists($rutaImagen))
                        <img src="{{ $rutaImagen }}" width="45" height="45" alt="Logo">
                    @else
                        <span style="font-size: 10px; color: #999;">Sin Logo</span>
                    @endif
                </td>
                
                <!-- Datos en texto -->
                <td style="width: 30%;"><strong>{{ $inst->name }}</strong></td>
                <td style="width: 38%;">{{ $inst->address }}</td>
                <td style="width: 20%;">{{ $inst->municipality->municipality ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>