<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Illuminate\Support\Facades\Auth;
use App\Models\Bitacora;

class ImpresoraController extends Controller
{
    public function imprimirActaApertura($id)
    {
        try {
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

            $planillas = DB::table('election_slates')
                ->where('fk_urna', $id)
                ->where('active', 1)
                ->get();

            $connector = new WindowsPrintConnector("POS80");
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("███ ███████ ███████   ▄████████▄ \n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ █████   █████    ██▓▓████▓▓██\n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ ███████ ███████   ▀████████▀ \n");
            $printer->text("INSTITUTO ESTATAL ELECTORAL\n");
            $printer->text("AGUASCALIENTES\n");
            $printer->text("================================================\n");

            $printer->setEmphasis(true);
            $printer->text("ACTA DE APERTURA DE CASILLA\n");
            $printer->setEmphasis(false);
            $printer->text("------------------------------------------------\n");

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Folio:       " . $urna->folio . "\n");
            $printer->text("Fecha/Hora:  " . date('d/m/Y', strtotime($urna->start_date)) . " a las " . date('H:i', strtotime($urna->start_time)) . "\n");

            $institucion = substr($urna->institution_name, 0, 35);
            $printer->text("Institucion: " . $institucion . "\n");

            $printer->text("Municipio:   " . ($urna->municipio_nombre ?? 'N/A') . "\n");
            $printer->text("Nivel:       " . ($urna->nivel_nombre ?? 'N/A') . "\n");
            $printer->text("Turno:       " . ($urna->turno_nombre ?? 'N/A') . "\n");
            $printer->text("------------------------------------------------\n");

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text("ESTADO INICIAL DE PLANILLAS\n");
            $printer->setEmphasis(false);
            $printer->text("------------------------------------------------\n");

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            foreach ($planillas as $planilla) {
                $votosTexto = "0 VOTOS";
                $nombre = substr($planilla->name, 0, 38);
                $espacios = 48 - strlen($nombre) - strlen($votosTexto);

                $linea = $nombre . str_repeat(" ", max(1, $espacios)) . $votosTexto . "\n";
                $printer->text($linea);
            }

            $printer->text("------------------------------------------------\n\n");

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("Se certifica que el sistema ha\n");
            $printer->text("inicializado correctamente los\n");
            $printer->text("contadores. Todas las planillas\n");
            $printer->text("comienzan la contienda con cero (0)\n");
            $printer->text("votos registrados.\n\n\n");

            $printer->text("Firma del Presidente de Casilla:\n\n\n");
            $printer->text("___________________________\n");
            $printer->text("( Firma )\n\n\n");
            $printer->text("¡El proceso electoral ha iniciado!\n\n\n\n\n\n");

            $printer->cut();
            $printer->close();

            Bitacora::registrarAccion('IMPRIMIR_TICKET', Auth::id(), 'urns', $id);

            return response()->json(['success' => true, 'message' => 'Acta de apertura impresa correctamente.']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Error al imprimir: ' . $e->getMessage()], 500);
        }
    }

    public function imprimirResultados($id)
    {
        try {
            $urna = DB::table('urns')
                ->join('institutions', 'urns.fk_institution', '=', 'institutions.id')
                ->select('urns.*', 'institutions.name as institution_name')
                ->where('urns.id', $id)
                ->first();

            if (!$urna) {
                return response()->json(['success' => false, 'error' => 'Urna no encontrada.'], 404);
            }

            $planillas = DB::table('election_slates')
                ->where('fk_urna', $id)
                ->where('active', 1)
                ->select('id as planilla_id', 'name')
                ->get();

            $filasVotos = DB::table('votes')
                ->select('fk_election_slate', 'booth_number', 'votes')
                ->where('fk_urna', $id)
                ->where('active', 1)
                ->get();

            $desgloseCasillas = $filasVotos->groupBy('fk_election_slate');

            $planillasStats = $planillas->map(function ($planilla) use ($desgloseCasillas) {
                $detalles = $desgloseCasillas->get($planilla->planilla_id) ?? collect();
                $planilla->desglose = $detalles;
                $planilla->total_votes = (int) $detalles->sum('votes');
                return $planilla;
            })->sortByDesc('total_votes')->values();

            $totalVotos = (int) $planillasStats->sum('total_votes');

            $connector = new WindowsPrintConnector("POS80");
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("███ ███████ ███████   ▄████████▄ \n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ █████   █████    ██▓▓████▓▓██\n");
            $printer->text("███ ██      ██       ██▓▓▓▓▓▓▓▓██\n");
            $printer->text("███ ███████ ███████   ▀████████▀ \n");
            $printer->text("INSTITUTO ESTATAL ELECTORAL\n");
            $printer->text("AGUASCALIENTES\n");
            $printer->text("================================================\n");

            $printer->setEmphasis(true);
            $printer->text("ACTA DE RESULTADOS OFICIAL\n");
            $printer->setEmphasis(false);
            $printer->text("------------------------------------------------\n");

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Folio:       " . $urna->folio . "\n");
            $printer->text("Cierre:      " . date('d/m/Y', strtotime($urna->closing_date)) . " a las " . date('H:i', strtotime($urna->closing_time)) . "\n");

            $institucion = substr($urna->institution_name, 0, 35);
            $printer->text("Institucion: " . $institucion . "\n");
            $printer->text("------------------------------------------------\n");

            $printer->setEmphasis(true);
            $printer->text(str_pad("CANDIDATO / PLANILLA", 43, " ", STR_PAD_RIGHT) . "VOTOS\n");
            $printer->setEmphasis(false);
            $printer->text("------------------------------------------------\n");

            foreach ($planillasStats as $res) {
                $printer->setEmphasis(true);
                $nombre = substr($res->name, 0, 40);
                $linea = str_pad($nombre, 43, " ", STR_PAD_RIGHT) . str_pad($res->total_votes, 5, " ", STR_PAD_BOTH) . "\n";
                $printer->text($linea);
                $printer->setEmphasis(false);

                foreach ($res->desglose as $detalle) {
                    $casillaTexto = $detalle->booth_number ? "Casilla " . $detalle->booth_number : "Casilla Gral";
                    $nombreMini = "  - " . substr($casillaTexto, 0, 35);
                    $lineaMini = str_pad($nombreMini, 43, " ", STR_PAD_RIGHT) . str_pad($detalle->votes, 5, " ", STR_PAD_BOTH) . "\n";
                    $printer->text($lineaMini);
                }
                $printer->text("\n");
            }

            $printer->text("------------------------------------------------\n");

            $printer->setEmphasis(true);
            $totTexto = "TOTAL VOTOS EMITIDOS: " . $totalVotos;
            $espTot = 48 - strlen($totTexto);
            $printer->text(str_repeat(" ", max(0, $espTot)) . $totTexto . "\n");
            $printer->setEmphasis(false);

            $printer->text("------------------------------------------------\n");
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("ESTADO: CERRADA Y COMPUTADA\n");
            $printer->text("------------------------------------------------\n\n");

            $printer->text("Firma del Presidente de Casilla:\n\n\n");
            $printer->text("___________________________\n");
            $printer->text("( Firma )\n\n\n");

            $printer->text("¡Gracias por participar en el\n");
            $printer->text("proceso democratico!\n\n\n\n\n\n");

            $printer->cut();
            $printer->close();

            Bitacora::registrarAccion('IMPRIMIR_TICKET', Auth::id(), 'urns', $id);

            return response()->json(['success' => true, 'message' => 'Acta de resultados impresa correctamente.']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Error al imprimir: ' . $e->getMessage()], 500);
        }
    }
}