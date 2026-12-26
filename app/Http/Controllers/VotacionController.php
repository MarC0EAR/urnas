<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use App\Models\Bitacora;

class VotacionController extends Controller
{
    // ==========================================
    // AYUDANTES PRIVADOS
    // ==========================================

    private function esKiosco(): bool
    {
        return Auth::check() && Auth::user()->fk_user_type == 3;
    }

    private function rutaInicio(): string
    {
        return $this->esKiosco() ? 'votacion.espera' : 'votaciones.index';
    }

    private function puedeOperar($urna, $user = null): bool
    {
        $user = $user ?? Auth::user();

        return $user && $urna
            && ($user->id == $urna->fk_user_creation || in_array($user->fk_user_type, [1, 2]));
    }

    private function asignacionActiva($urnaId)
    {
        return DB::table('session_urns')
            ->where('session_id', session()->getId())
            ->where('fk_urn', $urnaId)
            ->where('active', 1)
            ->first();
    }

    private function registrarDenegado($urnaId, string $motivo): void
    {
        Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'urns', $urnaId, null, [
            'motivo' => $motivo,
            'ruta'   => request()->path(),
        ]);
    }

    private function obtenerUrnaCompleta($id)
    {
        $urna = DB::table('urns')
            ->join('institutions', 'urns.fk_institution', '=', 'institutions.id')
            ->leftJoin('images as img_inst', 'institutions.fk_image', '=', 'img_inst.id')
            ->leftJoin('municipalities', 'institutions.fk_municipality', '=', 'municipalities.id')
            ->leftJoin('shifts', 'urns.fk_shift', '=', 'shifts.id')
            ->leftJoin('academic_levels', 'urns.fk_academic_levels', '=', 'academic_levels.id')
            ->leftJoin('users', 'urns.fk_user_creation', '=', 'users.id')
            ->select(
                'urns.*',
                'institutions.name as institution_name',
                'institutions.address',
                DB::raw("REPLACE(COALESCE(img_inst.path, 'default.png'), 'logos/', '') as imgInstitucion"),
                DB::raw("REPLACE(COALESCE(img_inst.path, 'default.png'), 'logos/', '') as shield"),
                'municipalities.municipality as municipio_nombre',
                'municipalities.municipality as municipality',
                'shifts.shift as turno_nombre',
                'shifts.shift as shift',
                'academic_levels.academic_level as nivel_nombre',
                'academic_levels.academic_level as academic_level',
                'users.name as created_by_user'
            )
            ->where('urns.id', $id)
            ->first();

        if ($urna) {
            $archivoEscudo = $urna->imgInstitucion ?? 'default.png';
            $urna->tieneEscudo = ($archivoEscudo !== 'default.png' && file_exists(public_path('logos/' . $archivoEscudo)));
        }

        return $urna;
    }

    // ==========================================
    // PANEL Y APERTURA
    // ==========================================

    public function index()
    {
        if ($this->esKiosco()) {
            return redirect()->route('votacion.espera');
        }

        try {
            $votaciones = DB::table('view_votaciones')
                ->whereIn('active', [1, 2])
                ->paginate(10);
        } catch (\Throwable $e) {
            $votaciones = DB::table('urns')
                ->join('institutions', 'urns.fk_institution', '=', 'institutions.id')
                ->leftJoin('images as img_inst', 'institutions.fk_image', '=', 'img_inst.id')
                ->leftJoin('shifts', 'urns.fk_shift', '=', 'shifts.id')
                ->leftJoin('academic_levels', 'urns.fk_academic_levels', '=', 'academic_levels.id')
                ->leftJoin('municipalities', 'institutions.fk_municipality', '=', 'municipalities.id')
                ->select(
                    'urns.*',
                    'institutions.name as institution_name',
                    DB::raw("REPLACE(COALESCE(img_inst.path, 'default.png'), 'logos/', '') as shield"),
                    'shifts.shift',
                    'academic_levels.academic_level',
                    'municipalities.municipality'
                )
                ->whereIn('urns.active', [1, 2])
                ->paginate(10);
        }

        return view('votaciones.index', compact('votaciones'));
    }

    public function iniciar($id)
    {
        $urnaBase = DB::table('urns')->where('id', $id)->first();
        if (!$urnaBase) {
            return redirect()->route('votaciones.index')->with('error', 'Registro de urna no encontrado en la base de datos.');
        }

        if (!$this->puedeOperar($urnaBase)) {
            $this->registrarDenegado($id, 'Intento de iniciar casilla ajena o sin privilegios');
            return redirect()->route('votaciones.index')->with('error', 'Esta cuenta no tiene privilegios para operar esta casilla.');
        }

        try {
            $urna = DB::table('view_inicio_votaciones')->where('id', $id)->first();
            $datosCompletos = $this->obtenerUrnaCompleta($id);
            if ($urna && $datosCompletos) {
                $urna->shield = $datosCompletos->shield;
                $urna->imgInstitucion = $datosCompletos->imgInstitucion;
                $urna->tieneEscudo = $datosCompletos->tieneEscudo;
            }
        } catch (\Throwable $e) {
            $urna = $this->obtenerUrnaCompleta($id);
        }

        if (!$urna) {
            return redirect()->route('votaciones.index')->with('error', 'Urna no encontrada.');
        }

        $urna->active = $urnaBase->active;

        if ($urna->active == 0) {
            return redirect()->route('votaciones.index')->with('error', 'Esta casilla ya ha sido cerrada.');
        }

        if ($urna->active == 2) {
            return redirect()->route('votaciones.boleta', $id);
        }

        return view('votaciones.iniciar', compact('urna'));
    }

    public function abrirCasilla($id)
    {
        $urnaActual = DB::table('urns')->where('id', $id)->first();

        if (!$urnaActual) {
            return redirect()->route('votaciones.index')->with('error', 'Urna no encontrada.');
        }

        $user = Auth::user();
        if (!$this->puedeOperar($urnaActual, $user)) {
            $this->registrarDenegado($id, 'Intento de abrir casilla ajena o sin privilegios');
            return redirect()->route('votaciones.index')->with('error', 'Esta cuenta no tiene privilegios para abrir esta casilla.');
        }

        if ($urnaActual->active == 0) {
            return redirect()->route('votaciones.index')->with('error', 'La casilla está cerrada y no acepta nuevas aperturas.');
        }

        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('fk_urna', $id)
            ->where('election_slates.active', 1)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        if ($urnaActual->active == 1) {
            if ($planillas->isEmpty()) {
                return redirect()->route('votaciones.iniciar', $id)
                    ->with('error', 'La casilla no tiene planillas activas. Agregue al menos una antes de abrirla.');
            }

            $votosPrevios = DB::table('votes')->where('fk_urna', $id)->sum('votes');
            if ($votosPrevios > 0) {
                return redirect()->route('votaciones.index')
                    ->with('error', 'Esta casilla ya tiene votos registrados de una jornada anterior. No se puede reabrir sin perder el conteo.');
            }

            $lock = Cache::lock('abrir_casilla_' . $id, 5);
            if ($lock->get()) {
                try {
                    DB::transaction(function () use ($id, $user, $planillas) {
                        $filasActualizadas = DB::table('urns')
                            ->where('id', $id)
                            ->where('active', 1)
                            ->update([
                                'active'       => 2,
                                'start_date'   => now()->toDateString(),
                                'start_time'   => now()->toTimeString(),
                                'election_day' => now()->toDateString()
                            ]);

                        if ($filasActualizadas > 0) {
                            Bitacora::registrarAccion('APERTURA_CASILLA', $user->id, 'urns', $id);

                            foreach ($planillas as $planilla) {
                                DB::table('votes')->updateOrInsert(
                                    ['fk_urna' => $id, 'fk_election_slate' => $planilla->id],
                                    ['votes' => 0, 'active' => 1]
                                );
                            }
                        }
                    });
                } finally {
                    optional($lock)->release();
                }
            }
        }

        $urna = $this->obtenerUrnaCompleta($id);

        return view('votaciones.acta_apertura', compact('urna', 'planillas'));
    }

    public function generarPdfActa($id)
    {
        $urnaActual = DB::table('urns')->where('id', $id)->first();
        if (!$urnaActual) return redirect()->route('votaciones.index');

        if (!$this->puedeOperar($urnaActual)) {
            $this->registrarDenegado($id, 'Intento de ver el acta de apertura sin privilegios');
            abort(403, 'Esta cuenta no tiene privilegios para ver el acta de esta casilla.');
        }

        if ($urnaActual->active != 2) {
            abort(403, 'El acta de apertura solo está disponible mientras la casilla está en curso.');
        }

        $urna = $this->obtenerUrnaCompleta($id);
        if (!$urna) return redirect()->route('votaciones.index');

        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('fk_urna', $id)
            ->where('election_slates.active', 1)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        Bitacora::registrarAccion('EXPORTAR_PDF', Auth::id(), 'urns', $id);

        $pdf = Pdf::loadView('votaciones.acta_apertura_pdf', compact('urna', 'planillas'));
        return $pdf->stream('Acta_Apertura_' . $urna->folio . '.pdf');
    }

    // ==========================================
    // BOLETA Y VOTO
    // ==========================================

    public function boleta($id)
    {
        $urna = $this->obtenerUrnaCompleta($id);
        $rutaError = $this->rutaInicio();

        if (!$urna) return redirect()->route($rutaError);

        if ($this->esKiosco()) {
            if (!$this->asignacionActiva($id)) {
                return redirect()->route('votacion.espera');
            }
        } elseif (!$this->puedeOperar($urna)) {
            $this->registrarDenegado($id, 'Intento de abrir la boleta de una casilla ajena');
            return redirect()->route('votaciones.index')->with('error', 'Esta cuenta no tiene privilegios para esta casilla.');
        }

        if ($urna->active == 0) {
            return redirect()->route($rutaError)->with('error', 'La casilla se encuentra cerrada.');
        }

        if ($urna->active == 1) {
            if ($this->esKiosco()) {
                return redirect()->route('votacion.espera');
            }
            return redirect()->route('votaciones.iniciar', $id)->with('error', 'Debe realizar la apertura formal de la casilla antes de votar.');
        }

        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('fk_urna', $id)
            ->where('election_slates.active', 1)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        foreach ($planillas as $planilla) {
            $planilla->candidatos = DB::table('election_slate_details')
                ->join('position_slate', 'election_slate_details.fk_position_slate', '=', 'position_slate.id')
                ->leftJoin('images', 'election_slate_details.fk_image', '=', 'images.id')
                ->select('election_slate_details.*', 'position_slate.position', 'images.path as photo')
                ->where('election_slate_details.fk_election_slate', $planilla->id)
                ->where('election_slate_details.active', 1)
                ->get();
        }

        return view('votaciones.boleta', compact('urna', 'planillas'));
    }

    public function registrarVoto(Request $request, $id)
    {
        $request->validate([
            'planilla_id' => 'required|integer'
        ]);

        $lock = Cache::lock('registrar_voto_' . session()->getId(), 3);
        if (!$lock->get()) {
            return redirect()->route('votaciones.boleta', $id)->with('voto_registrado', true);
        }

        try {
            $urnaAut = DB::table('urns')->where('id', $id)->first();
            if (!$urnaAut) {
                return redirect()->route($this->rutaInicio())->with('error', 'Urna no encontrada.');
            }

            // AHORA CABINA TIENE VALOR 0 POR DEFECTO PARA VOTOS DIRECTOS Y EL NÚMERO REAL SI ES KIOSCO
            $cabina = 0;
            if ($this->esKiosco()) {
                $asignacion = $this->asignacionActiva($id);
                if (!$asignacion) {
                    $this->registrarDenegado($id, 'Kiosco intentó votar en una urna que no tiene asignada');
                    abort(403, 'Este dispositivo no está asignado a esta casilla.');
                }
                $cabina = $asignacion->booth_number;
            } elseif (!$this->puedeOperar($urnaAut)) {
                $this->registrarDenegado($id, 'Intento de votar en una casilla ajena');
                abort(403, 'Esta cuenta no tiene privilegios para esta casilla.');
            }

            $resultado = DB::transaction(function () use ($id, $request, $cabina) {
                $urna = DB::table('urns')->where('id', $id)->lockForUpdate()->first();

                if (!$urna) return 'urna_no_encontrada';
                if ($urna->active != 2) return 'urna_no_disponible';

                $planillaValida = DB::table('election_slates')
                    ->where('id', $request->planilla_id)
                    ->where('fk_urna', $id)
                    ->where('active', 1)
                    ->exists();

                if (!$planillaValida) return 'planilla_invalida';

                // AHORA SEPARAMOS EL INCREMENTO POR PLANILLA Y POR NÚMERO DE CASILLA
                $filas = DB::table('votes')
                    ->where('fk_urna', $id)
                    ->where('fk_election_slate', $request->planilla_id)
                    ->where('booth_number', $cabina)
                    ->increment('votes');

                if ($filas === 0) {
                    DB::table('votes')->insert([
                        'fk_urna'           => $id,
                        'fk_election_slate' => $request->planilla_id,
                        'booth_number'      => $cabina,
                        'votes'             => 1,
                        'active'            => 1,
                    ]);
                }

                $votosTotalesParciales = DB::table('votes')->where('fk_urna', $id)->sum('votes');
                Bitacora::registrarAccion('VOTO_REGISTRADO', Auth::id(), 'urns', $id, null, [
                    'accion'                  => 'Voto emitido y contabilizado',
                    'cabina'                  => $cabina,
                    'votos_totales_parciales' => $votosTotalesParciales
                ]);

                return $urna;
            });

            if (is_string($resultado)) {
                return match ($resultado) {
                    'urna_no_encontrada', 'urna_no_disponible' => redirect()->route($this->rutaInicio())
                        ->with('error', 'No se pueden registrar votos: la casilla no está en curso o ya fue cerrada.'),
                    'planilla_invalida' => redirect()->route('votaciones.boleta', $id)
                        ->with('error', 'La planilla seleccionada no es válida o ya no está activa.'),
                };
            }

            if (!empty($resultado->printer) && $resultado->printer == 1) {
                try {
                    $this->imprimirComprobanteVoto($resultado, $request->planilla_id);
                    Bitacora::registrarAccion('IMPRIMIR_TICKET', Auth::id(), 'urns', $id);
                } catch (\Throwable $e) {
                    Log::error('Fallo impresora térmica: ' . $e->getMessage());
                }
            }

            return redirect()->route('votaciones.boleta', $id)->with('voto_registrado', true);
        } finally {
            optional($lock)->release();
        }
    }

    private function imprimirComprobanteVoto($urna, $planilla_id)
    {
        $planilla = DB::table('election_slates')->where('id', $planilla_id)->first();
        $institucion = DB::table('institutions')->where('id', $urna->fk_institution)->value('name');

        $institucionTxt = Str::limit(Str::ascii((string) $institucion), 27, '');
        $planillaTxt    = wordwrap(strtoupper(Str::ascii($planilla->name)), 20, "\n", true);

        $connector = new WindowsPrintConnector("POS80");
        $printer = new Printer($connector);

        try {
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("========================================\n");
            $printer->text("INSTITUTO ESTATAL ELECTORAL\n");
            $printer->setEmphasis(true);
            $printer->text("COMPROBANTE DE VOTO\n");
            $printer->setEmphasis(false);
            $printer->text("========================================\n\n");

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Folio Urna:  " . $urna->folio . "\n");
            $printer->text("Fecha/Hora:  " . date('d/m/Y H:i:s') . "\n");
            $printer->text("Institucion: " . $institucionTxt . "\n");
            $printer->text("----------------------------------------\n");

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("SU VOTO FUE REGISTRADO PARA:\n");
            $printer->setEmphasis(true);

            $printer->setTextSize(2, 2);
            $printer->text($planillaTxt . "\n");
            $printer->setTextSize(1, 1);

            $printer->setEmphasis(false);
            $printer->text("----------------------------------------\n\n");

            $printer->text("Tu voto es libre y secreto.\n");
            $printer->text("Gracias por participar!\n\n\n\n");

            $printer->cut();
        } finally {
            $printer->close();
        }
    }

    // ==========================================
    // CIERRE Y RESULTADOS
    // ==========================================

    private function obtenerEstadisticasPlanillas($id)
    {
        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('election_slates.fk_urna', $id)
            ->where('election_slates.active', 1)
            ->select(
                'election_slates.id as planilla_id',
                'election_slates.name',
                'images.path as photo'
            )
            ->get();

        $filasVotos = DB::table('votes')
            ->select('fk_election_slate', 'booth_number', 'votes')
            ->where('fk_urna', $id)
            ->where('active', 1)
            ->get();

        $desglosePorPlanilla = $filasVotos->groupBy('fk_election_slate');

        $planillasStats = $planillas->map(function ($planilla) use ($desglosePorPlanilla) {
            $detalles = $desglosePorPlanilla->get($planilla->planilla_id) ?? collect();
            $planilla->desglose = $detalles;
            $planilla->total_votes = (int) $detalles->sum('votes');
            return $planilla;
        })->sortByDesc('total_votes')->values();

        $totalVotos = (int) $planillasStats->sum('total_votes');

        return [$planillasStats, $totalVotos];
    }

    public function cerrarCasilla(Request $request, $id)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $email = Str::lower($request->email);

        $llave = 'cierre-casilla:' . $request->ip() . '|' . $email;
        if (RateLimiter::tooManyAttempts($llave, 5)) {
            Bitacora::registrarAccion('INICIO_FALLIDO', null, 'urns', $id, null, [
                'intento_email' => $email,
                'motivo'        => 'Bloqueo temporal por exceso de intentos al cerrar casilla'
            ]);
            $seg = RateLimiter::availableIn($llave);
            return back()->withErrors(['auth_cierre' => "Demasiados intentos. Espere {$seg} segundos."]);
        }

        $urna = DB::table('urns')->where('id', $id)->first();
        if (!$urna) {
            return redirect()->route($this->rutaInicio())->with('error', 'Urna no encontrada.');
        }

        $user = DB::table('users')->where('email', $email)->where('active', 1)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($llave, 300);
            Bitacora::registrarAccion('INICIO_FALLIDO', $user->id ?? null, 'urns', $id, null, [
                'intento_email' => $email,
                'motivo'        => 'Credenciales inválidas al intentar cerrar casilla'
            ]);
            return back()->withErrors(['auth_cierre' => 'Credenciales incorrectas. Intente nuevamente.']);
        }

        if (!$this->puedeOperar($urna, $user)) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', $user->id, 'urns', $id, null, [
                'motivo' => 'Usuario sin privilegios intentó cerrar la urna'
            ]);
            return back()->withErrors(['auth_cierre' => 'Esta cuenta no tiene privilegios para cerrar esta urna.']);
        }

        RateLimiter::clear($llave);

        $cerrada = DB::transaction(function () use ($id, $user) {
            $u = DB::table('urns')->where('id', $id)->lockForUpdate()->first();

            if (!$u || $u->active != 2) return false;

            DB::table('urns')
                ->where('id', $id)
                ->update([
                    'active'       => 0,
                    'closing_date' => now()->toDateString(),
                    'closing_time' => now()->toTimeString(),
                ]);

            $sesionesActivas = DB::table('session_urns')->where('fk_urn', $id)->where('active', 1)->pluck('session_id')->toArray();

            DB::table('session_urns')
                ->where('fk_urn', $id)
                ->where('active', 1)
                ->update(['active' => 0]);

            Bitacora::registrarAccion('CIERRE_CASILLA', $user->id, 'urns', $id,
                ['kioscos_desconectados' => $sesionesActivas],
                ['estado' => 'Cerrada']
            );

            return true;
        });

        if (!$cerrada && $urna->active != 0) {
            return back()->withErrors(['auth_cierre' => 'La casilla no está en curso (ya fue cerrada o aún no se abre).']);
        }

        Auth::loginUsingId($user->id);

        $urna = $this->obtenerUrnaCompleta($id);
        [$planillasStats, $totalVotos] = $this->obtenerEstadisticasPlanillas($id);

        return view('votaciones.resultados', compact('urna', 'planillasStats', 'totalVotos'));
    }

    public function generarPdfResultados($id)
    {
        $urnaActual = DB::table('urns')->where('id', $id)->first();
        if (!$urnaActual) return redirect()->route('votaciones.index');

        if (!$this->puedeOperar($urnaActual)) {
            $this->registrarDenegado($id, 'Intento de ver resultados sin privilegios');
            abort(403, 'Esta cuenta no tiene privilegios para ver los resultados de esta casilla.');
        }

        if ($urnaActual->active != 0) {
            return redirect()->route('votaciones.index')
                ->with('error', 'Los resultados finales solo están disponibles cuando la casilla está cerrada.');
        }

        $urna = $this->obtenerUrnaCompleta($id);
        if (!$urna) return redirect()->route('votaciones.index');

        [$planillasStats, $totalVotos] = $this->obtenerEstadisticasPlanillas($id);

        Bitacora::registrarAccion('EXPORTAR_PDF', Auth::id(), 'urns', $id);

        $pdf = Pdf::loadView('votaciones.resultados_pdf', compact('urna', 'planillasStats', 'totalVotos'));
        return $pdf->stream('Resultados_Finales_' . $urna->folio . '.pdf');
    }
    // ==========================================
    // ASIGNACIÓN DE KIOSCOS
    // ==========================================

    public function asignarUrnaSesion(Request $request)
    {
        $request->validate([
            'session_id'   => 'required|string',
            'fk_urn'       => 'required|integer|exists:urns,id',
            'booth_number' => 'required|integer|min:1',
        ]);

        $sessionId   = $request->session_id;
        $urnId       = $request->fk_urn;
        $boothNumber = $request->booth_number;
        $adminId     = Auth::id();

        $lock = Cache::lock('asignar_kiosco_' . $sessionId, 5);
        if (!$lock->get()) {
            return back()->with('success', "Dispositivo asignado como Casilla #$boothNumber.");
        }

        try {
            $urna = DB::table('urns')->where('id', $urnId)->whereIn('active', [1, 2])->first();
            if (!$urna) {
                return back()->with('error', 'La urna seleccionada está cerrada o no disponible.');
            }

            $esKioscoValido = DB::table('sessions')
                ->join('users', 'sessions.user_id', '=', 'users.id')
                ->where('sessions.id', $sessionId)
                ->where('users.fk_user_type', 3)
                ->exists();

            if (!$esKioscoValido) {
                return back()->with('error', 'El dispositivo no existe o no es un kiosco de votación.');
            }

            DB::transaction(function () use ($sessionId, $urnId, $boothNumber, $adminId) {
                $anterior = DB::table('session_urns')
                    ->where('session_id', $sessionId)
                    ->where('active', 1)
                    ->first(['fk_urn', 'booth_number']);

                DB::table('session_urns')
                    ->where('session_id', $sessionId)
                    ->update(['active' => 0]);

                $id = DB::table('session_urns')->insertGetId([
                    'session_id'     => $sessionId,
                    'fk_urn'         => $urnId,
                    'booth_number'   => $boothNumber,
                    'fk_assigned_by' => $adminId,
                    'active'         => 1,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                Bitacora::registrarAccion('CREACION', $adminId, 'session_urns', $id,
                    $anterior ? ['asignacion_anterior' => $anterior] : null,
                    [
                        'session_id'   => $sessionId,
                        'fk_urn'       => $urnId,
                        'booth_number' => $boothNumber,
                        'accion'       => 'Asignación remota de casilla'
                    ]
                );
            });

            return back()->with('success', "Dispositivo asignado como Casilla #$boothNumber.");
        } finally {
            optional($lock)->release();
        }
    }

    public function esperaAsignacion()
    {
        $sessionId = session()->getId();

        $asignacion = DB::table('session_urns')
            ->join('urns', 'session_urns.fk_urn', '=', 'urns.id')
            ->where('session_urns.session_id', $sessionId)
            ->where('session_urns.active', 1)
            ->select('session_urns.fk_urn', 'urns.active as estado_urna')
            ->first();

        if ($asignacion && $asignacion->estado_urna == 2) {
            return redirect()->route('votaciones.boleta', $asignacion->fk_urn);
        }

        return view('votaciones.espera');
    }

    public function estadoAsignacion()
    {
        $sessionId = session()->getId();

        $asignacion = DB::table('session_urns')
            ->join('urns', 'session_urns.fk_urn', '=', 'urns.id')
            ->where('session_urns.session_id', $sessionId)
            ->where('session_urns.active', 1)
            ->select('session_urns.fk_urn', 'urns.active as estado_urna')
            ->first();

        if ($asignacion) {
            if ($asignacion->estado_urna == 2) {
                return response()->json([
                    'asignada'     => true,
                    'redirect_url' => route('votaciones.boleta', $asignacion->fk_urn)
                ]);
            }

            return response()->json([
                'asignada'           => true,
                'esperando_apertura' => true
            ]);
        }

        return response()->json(['asignada' => false]);
    }

    // ==========================================
    // OTROS PDF
    // ==========================================

    public function generarPdfJornada($id)
    {
        $urnaActual = DB::table('urns')->where('id', $id)->first();
        if (!$urnaActual) return redirect()->route('votaciones.index');

        if (!$this->puedeOperar($urnaActual)) {
            $this->registrarDenegado($id, 'Intento de ver el acta de jornada sin privilegios');
            abort(403, 'Esta cuenta no tiene privilegios para ver el acta de esta casilla.');
        }

        $urna = $this->obtenerUrnaCompleta($id);
        if (!$urna) return redirect()->route('votaciones.index')->with('error', 'No se encontró la información de la casilla.');

        Bitacora::registrarAccion('EXPORTAR_PDF', Auth::id(), 'urns', $id);

        $pdf = Pdf::loadView('votaciones.acta_jornada_pdf', compact('urna'));
        return $pdf->stream('Acta_Jornada_' . $urna->folio . '.pdf');
    }

    public function generarPdfResultadosBlanco($id)
    {
        $urna = $this->obtenerUrnaCompleta($id);
        if (!$urna) return redirect()->route('votaciones.index');

        if (!$this->puedeOperar($urna)) {
            $this->registrarDenegado($id, 'Intento de ver el formato en blanco sin privilegios');
            abort(403, 'Esta cuenta no tiene privilegios para esta casilla.');
        }

        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('fk_urna', $id)
            ->where('election_slates.active', 1)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        Bitacora::registrarAccion('EXPORTAR_PDF', Auth::id(), 'urns', $id);

        $pdf = Pdf::loadView('votaciones.acta_resultados_blanco_pdf', compact('urna', 'planillas'));
        return $pdf->stream('Formato_Resultados_Blanco_' . $urna->folio . '.pdf');
    }
}