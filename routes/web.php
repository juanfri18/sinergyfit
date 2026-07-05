<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntrenamientoController;
use App\Http\Controllers\MetricaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ObjetivoController;
use App\Http\Controllers\AuthController;

// Sirve los ficheros de storage/app/public sin depender de symlink(). Algunos
// hostings compartidos (p.ej. este plan de Hostinger) deshabilitan symlink()
// y link() en php.ini por seguridad, asi que "php artisan storage:link" no
// puede funcionar nunca ahi. Si el symlink SI existe (Docker/local), Apache
// sirve el fichero estatico directamente y esta ruta ni se llega a ejecutar.
Route::get('/storage/{path}', function (string $path) {
    $root = realpath(storage_path('app/public'));
    $target = realpath(storage_path('app/public/' . $path));

    abort_unless($root && $target && str_starts_with($target, $root), 404);

    return response()->file($target);
})->where('path', '.*')->name('storage.local');

// Rutas Públicas de Autenticación (Solo para invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/registro-usuario', [AuthController::class, 'showRegisterForm'])->name('registro.form');
    Route::post('/registro-usuario', [AuthController::class, 'register'])->name('registro.post');
});

// Ruta de Logout (Solo para autenticados)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas Protegidas de la Aplicación
Route::middleware(['auth'])->group(function () {
    
    // Inicio / Dashboard
    Route::get('/', [EntrenamientoController::class, 'index'])->name('home');

    // Muro de Registro de Vista individual
    Route::get('/registro', function () {
        $ejercicios = \App\Models\Ejercicio::all()->groupBy('grupo_muscular');
        return view('registro', compact('ejercicios'));
    });

    // Entrenamientos
    Route::resource('entrenamientos', EntrenamientoController::class)->except(['create', 'show']);
    Route::get('/historial', [EntrenamientoController::class, 'historial'])->name('entrenamientos.historial');
    Route::get('/historial/exportar', [EntrenamientoController::class, 'exportCSV'])->name('entrenamientos.exportar');

    // Estadísticas
    Route::get('/estadisticas', [MetricaController::class, 'index']);

    // Objetivos
    Route::resource('objetivos', ObjetivoController::class)->only(['index', 'store', 'update', 'destroy']);

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'index']);
    Route::post('/perfil', [PerfilController::class, 'update']);

    // Calendario
    Route::get('/calendario', [EntrenamientoController::class, 'calendario']);
    Route::get('/api/calendario/eventos', [EntrenamientoController::class, 'eventosAPI']);

    // API de Gráficas AJAX
    Route::get('/api/metricas/dashboard', [MetricaController::class, 'dashboardAPI']);
    Route::get('/api/metricas/tipos', [MetricaController::class, 'tiposAPI']);
});