<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        // Solo Administradores y Desarrolladores pueden ver la bitácora
        if (!in_array(Auth::user()->fk_user_type, [2])) {
            abort(403, 'No tienes permisos para ver la bitácora.');
        }

        $query = DB::table('view_bitacora');
  
        // Filtro por nombre de usuario
        if ($request->filled('usuario')) {
            $query->where('user_name', 'like', '%' . $request->usuario . '%');
        }

        // Filtro por tipo de acción
        if ($request->filled('accion')) {
            $query->where('action_name', $request->accion);
        }

        // Filtro por tabla afectada
        if ($request->filled('tabla')) {
            $query->where('table_name', $request->tabla);
        }

        // Filtros de fecha (Desde / Hasta)
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        $registros = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Obtenemos los catálogos para llenar los <select> del filtro
        $acciones = DB::table('actions')->orderBy('name')->get();
        $tablas = DB::table('view_bitacora')->select('table_name')->distinct()->whereNotNull('table_name')->get();

        return view('bitacora.index', compact('registros', 'acciones', 'tablas'));
    }
}