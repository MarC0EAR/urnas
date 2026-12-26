<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Failed; // Conservamos solo el evento de fallo
use Illuminate\Support\Facades\Event;
use App\Models\Bitacora;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Detecta login fallido (intrusos) y lo registra con la acción correcta en español
        Event::listen(function (Failed $event) {
            $userId = $event->user ? $event->user->id : null;
            
            Bitacora::registrarAccion(
                'INICIO_FALLIDO', 
                $userId, 
                'users', 
                $userId, 
                null, 
                [
                    'email_intentado' => $event->credentials['email'] ?? 'desconocido',
                    'motivo' => 'Credenciales incorrectas en la pantalla de acceso principal'
                ]
            );
        });
    }
}