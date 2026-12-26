<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Resultados en Blanco - {{ $urna->folio }}</title>
    <style>
        @page { margin: 50px 70px; } 

        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 14px; 
            color: #000; 
            margin: 0; 
        }
        
        .header-table { 
            width: 100%; 
            margin-bottom: 20px; 
            border-collapse: collapse; 
        }
        .header-table td { vertical-align: middle; border: none; }
        .logo-left { width: 25%; text-align: left; }
        .logo-right { width: 25%; text-align: right; }
        .header-title { text-align: center; width: 50%; }
        
        h1 { margin: 0; font-size: 20px; font-weight: bold; line-height: 1.1; }
        h2 { margin: 10px 0 0 0; font-size: 16px; font-weight: bold; text-transform: uppercase; }
        
        .date-text { text-align: left; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .address-text { text-align: left; margin-bottom: 30px; font-size: 14px; }
        
        .intro-paragraph { 
            text-align: center; 
            font-size: 15px;
            margin-bottom: 30px; 
            padding: 0 20px;
            line-height: 1.5;
        }

        /* === TABLA INVISIBLE DE 2 COLUMNAS === */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .results-table th, .results-table td {
            border: none; /* Borra todos los bordes de la tabla */
            padding: 15px 10px;
            vertical-align: middle;
        }
        .results-table th {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            border-bottom: 2px solid #000; /* Solo dejamos una rayita abajo de los títulos */
        }
        .col-opcion { width: 60%; text-align: center; }
        .col-votos { width: 40%; text-align: center; } 
        
        /* Logos más grandes como en tu documento */
        .planilla-logo {
            max-height: 130px;
            max-width: 250px;
            object-fit: contain;
        }

        /* === RECUADRO NEGRO CON BORDE DE 4PX === */
        .caja-votos {
            width: 120px; /* Ancho de la caja */
            height: 90px; /* Alto de la caja */
            border: 4px solid #000; /* Borde grueso como pediste */
            margin: 0 auto; /* Lo centra en su columna */
        }

        .total-row td {
            font-weight: bold;
            font-size: 16px;
            padding-top: 30px;
        }
        .text-right { text-align: right; padding-right: 20px; }
    </style>
</head>
<body>

    <!-- ENCABEZADO -->
    <table class="header-table">
        <tr>
            <td class="logo-left">
                <img src="{{ public_path('img/logo-iee.png') }}" width="140" alt="IEE">
            </td>
            <td class="header-title">
                <h1>RESULTADO FINAL</h1>
                <h1>DE LA ELECCIÓN</h1>
                <h2>{{ $urna->institution_name }}</h2>
            </td>
            <td class="logo-right">
                @if(isset($urna->imgInstitucion) && !empty($urna->imgInstitucion) && !str_contains($urna->imgInstitucion, 'default.png'))
                    <img src="{{ public_path('logos/' . basename($urna->imgInstitucion)) }}" width="120" alt="Institución">
                @endif
            </td>
        </tr>
    </table>
    
    <div class="date-text">
        FECHA: {{ $urna->start_date ? date('d/m/Y', strtotime($urna->start_date)) : date('d/m/Y') }}
    </div>
    <div class="address-text">
        <strong>Domicilio:</strong> {{ $urna->address ?? '________________________________________________' }}
    </div>
            
    <div class="intro-paragraph">
        El Consejo Escolar de Elecciones tiene a bien dar a conocer el<br>
        resultado final de la Elección para la integración de la<br>
        Sociedad Estudiantil.
    </div>

    <!-- TABLA INVISIBLE -->
    <table class="results-table">
        <thead>
            <tr>
                <th class="col-opcion">OPCIÓN</th>
                <th class="col-votos">VOTOS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($planillas as $planilla)
            <tr>
                <td class="col-opcion">
                    <!-- SOLO LA FOTO, SIN EL NOMBRE -->
                    @if(!empty($planilla->photo))
                        <img src="{{ public_path($planilla->photo) }}" class="planilla-logo">
                    @else
                        <img src="{{ public_path('img/planillas/circulo.png') }}" class="planilla-logo">
                    @endif
                </td>
                <td class="col-votos">
                    <!-- RECUADRO PARA VOTOS -->
                    <div class="caja-votos"></div>
                </td>
            </tr>
            @endforeach
            
            <tr class="total-row">
                <td class="text-right">TOTAL DE VOTACIÓN</td>
                <td class="col-votos">
                    <!-- RECUADRO DEL TOTAL -->
                    <div class="caja-votos"></div> 
                </td>
            </tr>
        </tbody>
    </table>

</body>
</html>