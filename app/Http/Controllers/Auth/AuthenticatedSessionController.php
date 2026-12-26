<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Bitacora; // NUEVO: Importamos el modelo de Bitácora

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // NUEVO: Registro de Inicio de Sesión
        Bitacora::registrarAccion('INICIO_SESION', Auth::id(), 'users', Auth::id(), null, [
            'descripcion' => 'Inicio de sesión exitoso',
            'ip'          => $request->ip()
        ]);

        // 0. [REGLA ESTRICTA DE KIOSCO] 
        // Si es Operador/Invitado, anula cualquier destino e ignora la redirección por defecto.
        // Lo mandamos directo a la jaula de espera.
        if (Auth::user()->fk_user_type == 3) {
            return redirect()->route('votacion.espera');
        }

        // 1. Verificamos si el formulario envió un destino específico (Para Roles 1 y 2)
        if ($request->filled('destino')) {
            $destino = $request->input('destino');
            
            // 2. Si el destino es un nombre de ruta válido en Laravel, usamos route()
            if (\Illuminate\Support\Facades\Route::has($destino)) {
                return redirect()->route($destino);
            }
            
            // 3. Si no es una ruta nombrada, asumimos que es una URL (ej. /votaciones)
            return redirect($destino);
        }

        // 4. Redirección por defecto si algo falla y no hay destino
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // NUEVO: Guardamos el ID antes de destruir la sesión para la bitácora
        $userId = Auth::id();

        if ($userId) {
            Bitacora::registrarAccion('CIERRE_SESION', $userId, 'users', $userId, null, [
                'descripcion' => 'Cierre de sesión manual'
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}