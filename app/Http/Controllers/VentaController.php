<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class VentaController extends Controller
{
    public function imprimirActaApertura($id)
    {
        try {
            // 1. RECUPERAR DATOS DE LA URNA (Igual que en el PDF)
            $urna = DB::table('urns')
                ->join('institutions', 'urns.fk_institution', '=', 'institutions.id')
                ->leftJoin('municipalities', 'institutions.fk_municipality', '=', 'municipalities.id')
                ->leftJoin('shifts', 'urns.fk_shift', '=', 'shifts.id')
                ->leftJoin('academic_levels', 'urns.fk_academic_levels', '=', 'academic_levels.id')
                ->select(
                    'urns.*', 
                    'institutions.name as institution_name',
                    'municipalities.municipality as municipio_nombre',
                    'shifts.shift as turno_nombre',
                    'academic_levels.academic_level as nivel_nombre'
                ) 
                ->where('urns.id', $id)
                ->first();

            if (!$urna) {
                return response()->json(['success' => false, 'error' => 'Urna no encontrada.'], 404);
            }

            // 2. RECUPERAR PLANILLAS DE ESA URNA
            $planillas = DB::table('election_slates')
                ->where('fk_urna', $id)
                ->where('active', 1)
                ->get();

            // 3. CONEXIÓN A LA IMPRESORA TÉRMICA (Windows)
            $connector = new WindowsPrintConnector("POS80");
            $printer = new Printer($connector);

            // 4. LOGOTIPO Y ENCABEZADO
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("███ ███████ ███████   ▄████████▄ \n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ █████   █████    ██▓▓████▓▓██\n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ ███████ ███████   ▀████████▀ \n");
            $printer->text("INSTITUTO ESTATAL ELECTORAL\n");
            $printer->text("AGUASCALIENTES\n");
            $printer->text("========================================\n");

            // 5. TÍTULO DEL TICKET
            $printer->setEmphasis(true);
            $printer->text("ACTA DE APERTURA DE CASILLA\n");
            $printer->setEmphasis(false);
            $printer->text("----------------------------------------\n");

            // 6. DATOS GENERALES (Alineados a la izquierda)
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Folio:       " . $urna->folio . "\n");
            $printer->text("Fecha/Hora:  " . date('d/m/Y', strtotime($urna->start_date)) . " a las " . date('H:i', strtotime($urna->start_time)) . "\n");
            
            // Cortamos el nombre de la institución si es muy largo para evitar desbordes
            $institucion = substr($urna->institution_name, 0, 27);
            $printer->text("Institucion: " . $institucion . "\n");
            
            $printer->text("Municipio:   " . ($urna->municipio_nombre ?? 'N/A') . "\n");
            $printer->text("Nivel:       " . ($urna->nivel_nombre ?? 'N/A') . "\n");
            $printer->text("Turno:       " . ($urna->turno_nombre ?? 'N/A') . "\n");
            $printer->text("----------------------------------------\n");

            // 7. LISTADO DE PLANILLAS EN CERO
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text("ESTADO INICIAL DE PLANILLAS\n");
            $printer->setEmphasis(false);
            $printer->text("----------------------------------------\n");
            
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            foreach ($planillas as $planilla) {
                // Cálculo para alinear el nombre a la izq y "0 VOTOS" a la derecha (Total: 40 caracteres)
                $votosTexto = "0 VOTOS";
                // Limitar el nombre a 30 caracteres para que quepa bien
                $nombre = substr($planilla->name, 0, 30);
                // Calcular espacios necesarios en medio
                $espacios = 40 - strlen($nombre) - strlen($votosTexto);
                
                $linea = $nombre . str_repeat(" ", max(1, $espacios)) . $votosTexto . "\n";
                $printer->text($linea);
            }
            
            $printer->text("----------------------------------------\n\n");

            // 8. CERTIFICACIÓN Y FIRMAS
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("Se certifica que el sistema ha\n");
            $printer->text("inicializado correctamente los\n");
            $printer->text("contadores. Todas las planillas\n");
            $printer->text("comienzan la contienda con cero (0)\n");
            $printer->text("votos registrados.\n\n\n");

            $printer->text("Firma del Presidente de Casilla:\n\n\n");
            $printer->text(" ___________________________\n");
            $printer->text("        ( Firma )\n\n\n");

            // PIE DE PÁGINA
            $printer->text("¡El proceso electoral ha iniciado!\n\n\n");

            // CORTE AUTOMÁTICO DE PAPEL
            $printer->cut();
            
            // Cerrar conexión
            $printer->close();

            return response()->json([
                'success' => true, 
                'message' => 'Acta de apertura impresa correctamente.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'error' => 'Error al imprimir: ' . $e->getMessage()
            ], 500);
        }
    }
}