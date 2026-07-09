<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntrenamientoController;
use App\Http\Controllers\MetricaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ObjetivoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LegalController;
use App\Http\Middleware\RequierePerfilCompleto;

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

    // Login social. Solo "google" tiene credenciales configuradas por ahora;
    // facebook/apple devuelven un error controlado hasta que se activen (ver
    // AuthController::redirectToProvider).
    Route::get('/auth/{provider}/redirect', [AuthController::class, 'redirectToProvider'])
        ->where('provider', 'google|facebook|apple')
        ->name('auth.social.redirect');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])
        ->where('provider', 'google|facebook|apple');
});

// Ruta de Logout (Solo para autenticados)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// "Completar perfil" (altas por login social sin edad/altura/genero/nivel_actividad).
// Middleware "auth" solamente, SIN RequierePerfilCompleto, para no crear un bucle
// de redirecciones con el grupo protegido de abajo.
Route::middleware(['auth'])->group(function () {
    Route::get('/completar-perfil', [AuthController::class, 'completarPerfilForm'])->name('perfil.completar');
    Route::post('/completar-perfil', [AuthController::class, 'guardarPerfilCompletado']);
});

// Paginas legales (publicas, accesibles con o sin sesion)
Route::get('/legal/aviso-legal', [LegalController::class, 'avisoLegal'])->name('legal.aviso');
Route::get('/legal/privacidad', [LegalController::class, 'privacidad'])->name('legal.privacidad');
Route::get('/legal/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');
Route::get('/legal/terminos', [LegalController::class, 'terminos'])->name('legal.terminos');

// Raiz del dominio: landing publica para invitados, dashboard para quien tiene sesion.
// Publica a proposito (sin middleware 'auth') para que sirva de pagina de
// captacion/SEO; RequierePerfilCompleto es no-op si no hay usuario autenticado.
Route::get('/', [LandingController::class, 'index'])
    ->name('home')
    ->middleware(RequierePerfilCompleto::class);

// Rutas Protegidas de la Aplicación
Route::middleware(['auth', RequierePerfilCompleto::class])->group(function () {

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