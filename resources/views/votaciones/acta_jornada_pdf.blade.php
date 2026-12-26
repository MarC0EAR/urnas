<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Jornada Electoral - {{ $urna->folio }}</title>
    <style>
        /* Márgenes ajustados para dar la proporción exacta de un documento formal */
        @page { margin: 60px 80px; } 

        /* === PERSONAJE === */
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 14px; 
            color: #000; 
            line-height: 1.6; 
            margin: 0; 
        }
        
        .personaje {
            position: absolute;
            top: 775px;   /* Altura ajustada para que apunte justo entre Inicio y Cierre */
            left: 472px;  /* Lo empujamos al límite del margen izquierdo de la hoja */
            width: 250px; /* Tamaño reducido para que encaje en el margen sin tapar letras */
            z-index: 2; /* Lo aseguramos al fondo */
        }
        
        
        .header-table { 
            width: 100%; 
            margin-bottom: 40px; 
            border-collapse: collapse; 
        }
        .header-table td { vertical-align: middle; border: none; }
        .logo-left { width: 25%; text-align: left; }
        .logo-right { width: 25%; text-align: right; }
        .header-title { text-align: center; width: 50%; }
        
        h1 { margin: 0; font-size: 18px; font-weight: bold; }
        h2 { margin: 5px 0 0 0; font-size: 16px; font-weight: normal; }
        
        .paragraph { 
            text-align: justify; 
            margin-bottom: 20px; 
        }
        
        .section-title {
            font-weight: bold;
            margin-top: 35px;
            margin-bottom: 5px;
        }

        .signatures-title {
            text-align: center;
            font-weight: bold;
            margin-top: 60px;
            margin-bottom: 20px;
        }
        
        /* === TABLA COMO LA IMAGEN (6 FILAS, 2 COLUMNAS ASIMÉTRICAS) === */
        .signature-table {
            width: 100%;
            border-collapse: collapse; 
        }
        .signature-table td {
            border: 1px solid #000; /* Bordes negros para todas las celdas */
            height: 35px; /* Altura de cada fila para poder escribir */
        }
        .col-cargos {
            width: 25%; /* Columna izquierda más pequeña */
        }
        .col-firmas {
            width: 75%; /* Columna derecha más ancha */
        }
        
        u {
            text-decoration: none;
            border-bottom: 1px solid #000;
            padding: 0 5px;
        }

        .espacio-mano {
            display: inline-block;
            width: 70px;
            border-bottom: 1px solid #000;
        }
    </style>
</head>
<body>

    <!-- IMAGEN DEL PERSONAJE FLOTANTE -->
    <img src="{{ public_path('img/personaje.png') }}" class="personaje" alt="Mascota">

    <!-- ENCABEZADO -->
    <table class="header-table">
        <tr>
            <td class="logo-left">
                <img src="{{ public_path('img/logo-iee.png') }}" width="130" alt="IEE">
            </td>
            <td class="header-title">
                <h1>JORNADA ELECTORAL</h1>
                <h2>Acta de Instalación y clausura</h2>
            </td>
            <td class="logo-right">
                @if(isset($urna->imgInstitucion) && !empty($urna->imgInstitucion) && !str_contains($urna->imgInstitucion, 'default.png'))
                    <img src="{{ public_path('logos/' . basename($urna->imgInstitucion)) }}" width="120" alt="Institución">
                @endif
            </td>
        </tr>
    </table>
            
    <div class="paragraph">
        Siendo las <span class="espacio-mano"></span> hrs. del día <u>&nbsp;{{ $urna->start_date ? \Carbon\Carbon::parse($urna->start_date)->isoFormat('D \d\e MMMM \d\e Y') : '                                ' }}&nbsp;</u>, en las instalaciones de la <u>&nbsp;{{ $urna->institution_name }}&nbsp;</u>, ubicado en <u>&nbsp;{{ $urna->address ?? '                                                  ' }}&nbsp;</u> se reunieron las autoridades escolares, así como el Consejo Escolar de Elecciones.
    </div>

    <div class="paragraph">
        Ante la presencia de representantes de las planillas contrincantes, se dio inicio a la jornada de votación, dando fe de que la urna se encontraba vacía.
    </div>

    <div class="section-title">INICIO DE LA VOTACIÓN</div>
    <div class="paragraph">
        Siendo las <span class="espacio-mano"></span> hrs. se procede a iniciar la votación.
    </div>

    <div class="section-title">CIERRE DE LA VOTACIÓN</div>
    <div class="paragraph">
        Habiéndose recibido la votación del alumnado, siendo las <span class="espacio-mano"></span> hrs., se procede a cerrar la votación.
    </div>

    <div class="section-title">CLAUSURA DE LA CASILLA</div>
    <div class="paragraph">
        Siendo las <span class="espacio-mano"></span> hrs., se clausuró la casilla.
    </div>

    <!-- ZONA DE FIRMAS (6 filas y 2 columnas con bordes) -->
    <div class="signatures-title">MESA DIRECTIVA DE CASILLA</div>
    
    <table class="signature-table">
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
        <tr>
            <td class="col-cargos"></td>
            <td class="col-firmas"></td>
        </tr>
    </table>

</body>
</html>