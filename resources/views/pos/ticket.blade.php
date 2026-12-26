<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Resultados - #{{ $votacion->id ?? 1 }}</title>
</head>
<body onload="window.print();">
<pre style="font-family: 'Courier New', Courier, monospace; font-size: 11px; margin: 0; line-height: 1.2;">
================================================
            SISTEMA DE VOTACIONES
              ACTA DE RESULTADOS
================================================
Institucion: Universidad Tecnologica
Eleccion:    Consejo Estudiantil 2026
Casilla:     #01 - Principal
Fecha:       {{ date('d/m/Y H:i:s') }}
------------------------------------------------
CANDIDATO / PLANILLA          VOTOS
------------------------------------------------
Planilla Roja (A)             145
Planilla Verde (B)             92
Planilla Azul (C)              68
------------------------------------------------
Total Boletas Emitidas:       305
Votos Nulos:                    3
Votos en Blanco:                2
------------------------------------------------
ESTADO: CERRADA Y COMPUTADA
------------------------------------------------
 
Firma del Presidente de Casilla:
 
 
 
       _________________________________
                 (  Firma  )
 
================================================
        ¡Gracias por participar en el 
            proceso democratico!
             ___ _____ _____ 
            |_ _|  ___|  ___|
             | || |___| |_ 
             | ||  _| |  _|  
             | || |___| |___ 
            |___|_____|_____|
================================================
</pre>
</body>
</html>