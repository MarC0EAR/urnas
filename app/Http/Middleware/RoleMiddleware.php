<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Bitacora; // Importamos el modelo de Bitácora

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Verificamos que el usuario esté logueado
        if (!auth()->check()) {
            abort(401, 'No autenticado.');
        }

        // 2. Verificamos si su tipo de usuario (rol) está en la lista de roles permitidos para esta ruta
        if (!in_array(auth()->user()->fk_user_type, $roles)) {
            
            // 👇 NUEVO: REGISTRO DE SEGURIDAD EN BITÁCORA 👇
            // Capturamos el intento de acceso no autorizado antes de abortar
            Bitacora::registrarAccion(
                'ACCESO_DENEGADO', 
                auth()->id(), 
                null, 
                null, 
                null, 
                [
                    'ruta' => $request->path(),
                    'metodo' => $request->method(),
                    'motivo' => 'Intento de acceso a ruta protegida mediante URL directa',
                    'rol_del_usuario' => auth()->user()->fk_user_type,
                    'roles_permitidos' => $roles
                ]
            );

            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}