<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $tipo = (int) Auth::user()->fk_user_type;

        // Kiosco: directo a la sala de espera
        if ($tipo === 3) {
            return redirect()->route('votacion.espera');
        }

        // Whitelist: solo administradores (1) y sistemas (2)
        abort_unless(in_array($tipo, [1, 2], true), 403);

        $urnasDisponibles = DB::table('urns')
            ->leftJoin('institutions', 'urns.fk_institution', '=', 'institutions.id')
            ->whereIn('urns.active', [1, 2])
            ->select(
                'urns.id',
                'urns.folio',
                'urns.active',
                DB::raw('COALESCE(institutions.name, "Sin Institución") as institucion')
            )
            ->get();

        $dispositivos = DB::table('sessions')
            ->whereNotNull('sessions.user_id')
            ->leftJoin('users', 'sessions.user_id', '=', 'users.id')
            ->select(
                'sessions.id as session_id',
                'sessions.user_id',
                'sessions.ip_address',
                'sessions.user_agent',
                'sessions.last_activity',
                'users.name'
            )
            ->orderBy('sessions.last_activity', 'desc')
            ->get();

        $sessionIds = $dispositivos->pluck('session_id');

        // Urnas asignadas: 1 consulta para todas las sesiones
        $asignadas = DB::table('session_urns')
            ->join('urns', 'session_urns.fk_urn', '=', 'urns.id')
            ->whereIn('session_urns.session_id', $sessionIds)
            ->where('session_urns.active', 1)
            ->select('session_urns.session_id', 'urns.id', 'urns.folio', 'session_urns.booth_number')
            ->get()
            ->keyBy('session_id');

        $logins = DB::table('view_bitacora')
            ->where('action_name', 'INICIO_SESION')
            ->whereIn('user_name', $dispositivos->pluck('name')->filter()->unique())
            ->select('user_name', 'ip_address', 'user_agent', DB::raw('MAX(created_at) as created_at'))
            ->groupBy('user_name', 'ip_address', 'user_agent')
            ->get()
            ->keyBy(fn ($r) => $r->user_name . '|' . $r->ip_address . '|' . $r->user_agent);

        foreach ($dispositivos as $disp) {
            $disp->login_time = $logins[$disp->name . '|' . $disp->ip_address . '|' . $disp->user_agent]->created_at ?? null;
            $disp->assigned_urn = $asignadas[$disp->session_id] ?? null;
        }

        return view('dashboard', compact('dispositivos', 'urnasDisponibles'));
    }
}