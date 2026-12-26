<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\InstitucionController;
use App\Http\Controllers\EleccionController;
use App\Http\Controllers\VotacionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ImpresoraController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // =========================================================================
    // 1. EL ENRUTADOR PRINCIPAL (Atrapa a todos al iniciar sesión)
    // =========================================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // =========================================================================
    // 2. RUTAS LIBRES (Todo mundo tiene acceso, incluido Rol 3)
    // =========================================================================
    
    // Kiosco: Votaciones
    Route::get('/votacion/espera', [VotacionController::class, 'esperaAsignacion'])->name('votacion.espera');
    Route::get('/votacion/estado-asignacion', [VotacionController::class, 'estadoAsignacion'])->name('votacion.estado_asignacion');
    Route::get('/votaciones/{id}/boleta', [VotacionController::class, 'boleta'])->name('votaciones.boleta');
    Route::post('/votaciones/{id}/votar', [VotacionController::class, 'registrarVoto'])->name('votaciones.votar');
    Route::post('/votaciones/{id}/cerrar', [VotacionController::class, 'cerrarCasilla'])->name('votaciones.cerrar');

    // Kiosco: Cuestionarios
    Route::get('/mis-consultas', [App\Http\Controllers\QuizController::class, 'publicIndex'])->name('quizzes.public_index');
    Route::post('/mis-consultas/acceso', [QuizController::class, 'acceso'])->middleware('throttle:10,1')->name('quizzes.acceso');
    Route::post('/mis-consultas/salir-kiosco', [App\Http\Controllers\QuizController::class, 'salirKiosco'])->name('quizzes.salir_kiosco');
    Route::get('/mis-consultas/{folio}/responder', [App\Http\Controllers\QuizController::class, 'responder'])->name('quizzes.responder');
    Route::post('/mis-consultas/{quiz}/guardar-respuestas', [App\Http\Controllers\QuizController::class, 'guardarRespuestas'])->name('quizzes.guardar_respuestas');
    

    // =========================================================================
    // 3. RUTAS EXCLUSIVAS PARA ADMINISTRADORES (Rol 1 y 2 bloquean al Rol 3)
    // =========================================================================
    Route::middleware(['role:1,2'])->group(function () {
        
        // Módulo Votaciones y Host de Urnas
        Route::get('/votaciones', [VotacionController::class, 'index'])->name('votaciones.index');
        Route::get('/votaciones/{id}/iniciar', [VotacionController::class, 'iniciar'])->name('votaciones.iniciar');
        Route::post('/votacion/validar', [VotacionController::class, 'validarFolio'])->name('votacion.validar');
        Route::get('/votacion/acceso', [VotacionController::class, 'acceso'])->name('votacion.acceso');
        Route::post('/votaciones/{id}/abrir', [VotacionController::class, 'abrirCasilla'])->name('votaciones.abrir');
        Route::post('/sesiones/asignar-urna', [VotacionController::class, 'asignarUrnaSesion'])->name('sesiones.asignar_urna');

        // Módulos Administrativos Básicos
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index'); 
        Route::get('/instituciones', [InstitucionController::class, 'index'])->name('instituciones.index');
        Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
        
        // Creación, Edición y Borrado
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update'); 
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        Route::post('/instituciones', [InstitucionController::class, 'store'])->name('instituciones.store');
        Route::put('/instituciones/{institution}', [InstitucionController::class, 'update'])->name('instituciones.update');
        Route::delete('/instituciones/{institution}', [InstitucionController::class, 'destroy'])->name('instituciones.destroy');
        Route::resource('elecciones', EleccionController::class)->except(['show']);
        Route::get('/elecciones/{id}/exportar', [EleccionController::class, 'exportar'])->name('elecciones.exportar');
        Route::post('/elecciones/importar', [EleccionController::class, 'importar'])->name('elecciones.importar');
        
        Route::get('/elecciones/{id}/configurar', [EleccionController::class, 'configurar'])->name('elecciones.configurar');
        Route::get('/planillas/{idPlanilla}/miembros', [EleccionController::class, 'miembrosIndex'])->name('planillas.miembros');
        Route::post('/elecciones/{id}/planillas', [EleccionController::class, 'storePlanilla'])->name('planillas.store');
        Route::put('/planillas/{id}', [EleccionController::class, 'updatePlanilla'])->name('planillas.update');
        Route::delete('/planillas/{id}', [EleccionController::class, 'destroyPlanilla'])->name('planillas.destroy');
        Route::post('/planillas/{idPlanilla}/miembros', [EleccionController::class, 'storeMiembro'])->name('miembros.store');
        Route::put('/miembros/{id}', [EleccionController::class, 'updateMiembro'])->name('miembros.update');
        Route::delete('/miembros/{id}', [EleccionController::class, 'destroyMiembro'])->name('miembros.destroy');
        
        Route::resource('quizzes', QuizController::class)->except(['index', 'show']);
        Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
        Route::put('/quizzes/{quiz}/questions/{question}', [QuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
        Route::delete('/quizzes/{quiz}/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
        
        // Reportes, PDFs y Exportaciones
        Route::get('/instituciones/pdf', [InstitucionController::class, 'generarPDF'])->name('instituciones.pdf');
        Route::get('/votaciones/{id}/acta/pdf', [VotacionController::class, 'generarPdfActa'])->name('votaciones.acta.pdf');
        Route::get('/votaciones/{id}/resultados/pdf', [VotacionController::class, 'generarPdfResultados'])->name('votaciones.resultados.pdf');
        Route::get('/votaciones/{id}/jornada/pdf', [VotacionController::class, 'generarPdfJornada'])->name('votaciones.jornada.pdf');
        Route::get('/votaciones/{id}/resultados/blanco', [VotacionController::class, 'generarPdfResultadosBlanco'])->name('votaciones.resultados_blanco.pdf');
        Route::get('/quizzes/{quiz}/export', [QuizController::class, 'export'])->name('quizzes.export');
        Route::post('/ventas/{id}/ticket', [VentaController::class, 'imprimirTicket'])->name('ventas.ticket');
        Route::post('/ventas/{id}/ticket-red', [VentaController::class, 'imprimirRed'])->name('ventas.ticket.red');
        Route::post('/ventas/imprimir/{id}', [ImpresoraController::class, 'imprimirActaApertura'])->name('imprimir.acta');
        Route::post('/imprimir/resultados/{id}', [ImpresoraController::class, 'imprimirResultados'])->name('imprimir.resultados');
        // 👇 CAMBIO AQUÍ: Permitir GET para que el fetch() de JS funcione sin error 405
Route::match(['get', 'post'], '/ventas/imprimir/{id}', [ImpresoraController::class, 'imprimirActaApertura'])->name('imprimir.acta');
Route::match(['get', 'post'], '/imprimir/resultados/{id}', [ImpresoraController::class, 'imprimirResultados'])->name('imprimir.resultados');
    });

    // =========================================================================
    // RUTAS DINÁMICAS (AL FINAL PARA EVITAR SECUESTROS)
    // =========================================================================
    Route::middleware(['role:1,2'])->group(function () {
        Route::get('/elecciones/{eleccion}', [EleccionController::class, 'show'])->name('elecciones.show');
        Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    });

    // =========================================================================
    // 4. RUTAS CRÍTICAS (SÓLO Rol 2 - Sistemas/Desarrollador)
    // =========================================================================
    Route::middleware(['role:2'])->group(function () {
        Route::patch('/usuarios/{usuario}/activar', [UsuarioController::class, 'activar'])->name('usuarios.activar');
        Route::patch('/instituciones/{institution}/activar', [InstitucionController::class, 'activar'])->name('instituciones.activar');
        Route::patch('/elecciones/{eleccion}/activar', [EleccionController::class, 'activar'])->name('elecciones.activar');
        Route::patch('/quizzes/{quiz}/activar', [QuizController::class, 'activar'])->name('quizzes.activar');
        Route::get('/bitacora', [BitacoraController::class, 'index'])->name('bitacora.index');
    });

    // =========================================================================
    // Rutas de Perfil (solo Rol 1 y 2; el kiosco no edita ni borra su cuenta)
    // =========================================================================
    Route::middleware(['role:1,2'])->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

});

require __DIR__.'/auth.php';