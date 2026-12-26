<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Resultados Oficiales - {{ $urna->folio }}</title>
    <style>
        @page { margin: 20px 60px 20px 60px; }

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

        .winner-row td { background-color: #fdfae8 !important; font-weight: bold; color: #070107; }
        .winner-text { color: #C126B8; font-size: 10px; text-transform: uppercase; font-weight: bold; display: block; margin-top: 4px; }

        .total-box { margin-top: 20px; text-align: right; font-size: 14px; font-weight: bold; padding: 10px; border-bottom: 2px solid #C126B8; display: inline-block; float: right; }

        .certificacion { clear: both; margin-top: 40px; border: 2px solid #C126B8; padding: 15px; text-align: center; font-weight: bold; font-size: 11px; background-color: #fcf8ee; color: #C126B8; }
    </style>
</head>
<body>

    <!-- ENCABEZADO Y LOGOS -->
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
        <h1>Acta de Resultados Oficiales</h1>
        <p style="font-weight: normal; margin-top: 5px;">
            Fecha de cierre y cómputo: {{ date('d/m/Y', strtotime($urna->closing_date)) }} a las {{ date('H:i', strtotime($urna->closing_time)) }} hrs
        </p>
    </div>

    <!-- INFORMACIÓN GENERAL -->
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
            <th>Apertura</th>
            <td>{{ date('d/m/Y H:i', strtotime($urna->start_date . ' ' . $urna->start_time)) }}</td>
        </tr>
    </table>

    <!-- RESULTADOS POR PLANILLA -->
    <h3 style="color: #C126B8; font-size: 14px; text-transform: uppercase; margin-bottom: 5px;">Cómputo Final de Votos</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 12%; text-align: center;">Posición</th>
                <th style="width: 13%; text-align: center;">Emblema</th>
                <th style="width: 55%;">Nombre de la Planilla y Desglose</th>
                <th style="width: 20%; text-align: center;">Total Obtenido</th>
            </tr>
        </thead>
        <tbody>
            @foreach($planillasStats as $index => $resultado)
            <tr class="{{ $index === 0 ? 'winner-row' : '' }}">
                <td style="text-align: center; font-size: 16px; font-weight: bold;">
                    #{{ $index + 1 }}
                </td>
                <td style="text-align: center;">
                    @if(!empty($resultado->photo))
                        <img src="{{ public_path($resultado->photo) }}" width="40" height="40" style="border-radius: 50%; object-fit: cover;">
                    @else
                        <img src="{{ public_path('img/planillas/circulo.png') }}" width="40" height="40">
                    @endif
                </td>
                <td style="padding: 10px;">
                    <strong style="font-size: 13px;">{{ $resultado->name }}</strong>
                    @if($index === 0)
                        <span class="winner-text">Planilla Ganadora</span>
                    @endif

                    <!-- Desglose Miniatura -->
                    <div style="margin-top: 8px; font-size: 9px; color: #555;">
                        @forelse($resultado->desglose as $detalle)
                            <span style="display: inline-block; background-color: #eee; padding: 3px 6px; border: 1px solid #ccc; border-radius: 3px; margin-right: 5px; margin-bottom: 3px;">
                                Casilla {{ $detalle->booth_number ?: 'General' }}: <strong>{{ $detalle->votes }}</strong>
                            </span>
                        @empty
                            <span style="display: inline-block; background-color: #f4f6f8; padding: 3px 6px; border: 1px solid #ddd; border-radius: 3px; color: #777;">
                                Sin votos registrados
                            </span>
                        @endforelse
                    </div>
                </td>
                <td style="text-align: center; font-size: 16px; font-weight: bold; color: {{ $index === 0 ? '#070107' : '#C126B8' }};">
                    {{ $resultado->total_votes }} VOTOS
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        TOTAL DE VOTOS EMITIDOS: <span style="color: #C126B8; font-size: 18px;">{{ $totalVotos }}</span>
    </div>

    <!-- CERTIFICACIÓN -->
    <div class="certificacion">
        Se certifica que la casilla identificada con el folio {{ $urna->folio }} ha sido cerrada de manera definitiva y el sistema ha computado inalterablemente los votos electrónicos depositados durante la jornada electoral.
    </div>

</body>
</html>