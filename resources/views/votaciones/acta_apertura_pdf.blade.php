<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Apertura - {{ $urna->folio }}</title>
    <style>
        /* La regla @page controla los márgenes físicos del PDF */
        @page { margin: 20px 60px 20px 60px; } 

        /* Le quitamos el margin general al body para que respete el @page */
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; margin: 0; }
        
        .header-table { width: 100%; border-bottom: 3px solid #070107; padding-bottom: 15px; margin-bottom: 1px; border-collapse: collapse; }
        .header-table td { vertical-align: middle; border: none; }
        .logo-left { width: 25%; text-align: left; }
        .logo-right { width: 25%; text-align: right; }
        .header-title { text-align: center; width: 50%; }
        .header-title h1 { color: #080208; margin: 0; font-size: 20px; text-transform: uppercase; font-weight: bold; }
        .header-title p { margin: 5px 0 0 0; color: #666; font-size: 12px; font-weight: bold; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table th { background-color: #f4f6f8; color: #C126B8; padding: 10px; text-align: left; border: 1px solid #ddd; text-transform: uppercase; font-size: 10px; width: 20%; }
        .info-table td { padding: 10px; border: 1px solid #ddd; font-weight: bold; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background-color: #C126B8; color: #ffffff; padding: 12px 10px; text-align: left; text-transform: uppercase; font-size: 10px; border: 1px solid #C126B8; }
        .data-table td { padding: 10px; border-bottom: 1px solid #ddd; border-left: 1px solid #ddd; border-right: 1px solid #ddd; vertical-align: middle; }
        .data-table tr:nth-child(even) { background-color: #f4f6f8; }
        .certificacion { margin-top: 30px; border: 2px solid #C126B8; padding: 15px; text-align: center; font-weight: bold; font-size: 11px; background-color: #fcf8ee; color: #C126B8; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="logo-left">
                <img src="{{ public_path('img/logo-iee.png') }}" width="130" alt="IEE Aguascalientes">
            </td>
            <td class="header-title">
                @if(isset($urna->imgInstitucion) && !empty($urna->imgInstitucion) && !str_contains($urna->imgInstitucion, 'default.png'))
                    <img src="{{ public_path('logos/' . basename($urna->imgInstitucion)) }}" width="60" style="margin-top: 10px;" alt="Logo Institución">
                @endif
            </td>
            <td class="logo-right">
                <img src="{{ public_path('img/logo-ieelige.png') }}" width="130" alt="IEElige"> 
            </td>
        </tr>
    </table>
    
    <div style="text-align: center;">
        <h1>Acta de Apertura de Casilla</h1>
        <p style="font-weight: normal; margin-top: 5px;">
            Fecha de emisión: {{ date('d/m/Y') }} a las {{ date('H:i') }} hrs
        </p>
    </div>
            
    <table class="info-table">
        <tr>
            <th>Institución</th>
            <td colspan="3">{{ $urna->institution_name }}</td>
        </tr>
        <tr>
            <th>Municipio</th>
            <td colspan="3">{{ $urna->municipio_nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Nivel</th>
            <td>{{ $urna->nivel_nombre ?? 'N/A' }}</td>
            <th>Turno</th>
            <td>{{ $urna->turno_nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Folio Asignado</th>
            <td>{{ $urna->folio }}</td>
            <th>Jornada</th>
            <td>{{ $urna->start_date ?? date('Y-m-d') }}</td>
        </tr>
    </table>

    <h3 style="color: #C126B8; font-size: 14px; text-transform: uppercase; margin-bottom: 5px;">Estado Inicial de Planillas</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%; text-align: center;">Emblema</th>
                <th style="width: 60%;">Nombre de la Planilla</th>
                <th style="width: 25%; text-align: center;">Votos Registrados</th>
            </tr>
        </thead>
        <tbody>
            @foreach($planillas as $planilla)
            <tr>
                <td style="text-align: center;">
                    @if(!empty($planilla->photo))
                        <img src="{{ public_path($planilla->photo) }}" width="45" height="45" style="border-radius: 50%; object-fit: cover;">
                    @else
                        <img src="{{ public_path('img/planillas/circulo.png') }}" width="45" height="45">
                    @endif
                </td>
                <td><strong>{{ $planilla->name }}</strong></td>
                <td style="text-align: center; font-size: 16px; font-weight: bold; color: #C126B8;">
                    0 VOTOS
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="certificacion">
        Se certifica que el sistema ha inicializado correctamente los contadores de la urna virtual. Todas las planillas registradas comienzan la contienda electoral con cero (0) votos.
    </div>

</body>
</html>