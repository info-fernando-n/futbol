<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GameMatchController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RefereeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard Principal (Clasificación, Resumen, Goleadores y Gráficos)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Equipos (lectura para todos; creación/edición/eliminación solo Administrador)
    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::middleware(['role:Administrador'])->group(function () {
        Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
        Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
        Route::get('/teams/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
        Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
        Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');
    });
    Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');

    // Jugadores (lectura para todos; crear/editar/eliminar con permiso 'gestionar jugadores': Administrador y Capitan)
    Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
    Route::middleware(['permission:gestionar jugadores'])->group(function () {
        Route::get('/players/create', [PlayerController::class, 'create'])->name('players.create');
        Route::post('/players', [PlayerController::class, 'store'])->name('players.store');
        Route::get('/players/{player}/edit', [PlayerController::class, 'edit'])->name('players.edit');
        Route::put('/players/{player}', [PlayerController::class, 'update'])->name('players.update');
        Route::delete('/players/{player}', [PlayerController::class, 'destroy'])->name('players.destroy');
    });
    Route::get('/players/{player}', [PlayerController::class, 'show'])->name('players.show');

    // Árbitros y Guardalíneas (lectura para todos; gestión solo Administrador)
    Route::get('/referees', [RefereeController::class, 'index'])->name('referees.index');
    Route::middleware(['role:Administrador'])->group(function () {
        Route::get('/referees/create', [RefereeController::class, 'create'])->name('referees.create');
        Route::post('/referees', [RefereeController::class, 'store'])->name('referees.store');
        Route::get('/referees/{referee}/edit', [RefereeController::class, 'edit'])->name('referees.edit');
        Route::put('/referees/{referee}', [RefereeController::class, 'update'])->name('referees.update');
        Route::delete('/referees/{referee}', [RefereeController::class, 'destroy'])->name('referees.destroy');
    });
    Route::get('/referees/{referee}', [RefereeController::class, 'show'])->name('referees.show');

    // Calendario y Acta (lectura para todos los roles autenticados, incluido Jugador)
    Route::get('/matches', [GameMatchController::class, 'index'])->name('matches.index');

    Route::middleware(['role:Administrador'])->group(function () {
        Route::post('/fixture/generate', [GameMatchController::class, 'generateFixture'])->name('fixture.generate');
    });

    // Generación de fixture exclusiva de Administrador
    Route::middleware(['role:Administrador'])->group(function () {
        Route::post('/fixture/generate', [GameMatchController::class, 'generateFixture'])->name('fixture.generate');
    });

    // Resultados y Árbitro (accesible para Planillero con permiso 'registrar resultados' y Administrador)
    // Resultados, Árbitro y Goles (solo quien tenga 'registrar resultados', ej. Administrador)
    Route::middleware(['permission:registrar resultados'])->group(function () {
        Route::get('/matches/create', [GameMatchController::class, 'create'])->name('matches.create');
        Route::post('/matches', [GameMatchController::class, 'store'])->name('matches.store');
        Route::get('/matches/{match}/edit', [GameMatchController::class, 'edit'])->name('matches.edit');
        Route::put('/matches/{match}', [GameMatchController::class, 'update'])->name('matches.update');
        Route::patch('/matches/{match}', [GameMatchController::class, 'update']);
        Route::delete('/matches/{match}', [GameMatchController::class, 'destroy'])->name('matches.destroy');
        Route::resource('goals', GoalController::class)->except(['index', 'show']);
    });

    // Alineaciones Titulares y Reservas (Administrador y Capitan)
    Route::middleware(['permission:gestionar alineaciones'])->group(function () {
        Route::post('/matches/{match}/lineup', [GameMatchController::class, 'saveLineup'])->name('matches.lineup');
    });

    Route::get('/matches/{match}', [GameMatchController::class, 'show'])->name('matches.show');
    Route::get('/goals', [GoalController::class, 'index'])->name('goals.index');

    // Alineaciones en Acta (protegida por permiso 'gestionar alineaciones')
    Route::middleware(['permission:gestionar alineaciones'])->group(function () {
        Route::post('/matches/{match}/lineup', [GameMatchController::class, 'saveLineup'])->name('matches.lineup');
    });

    Route::get('/matches/{match}', [GameMatchController::class, 'show'])->name('matches.show');
    Route::get('/goals', [GoalController::class, 'index'])->name('goals.index');

    // Galería de Fotos (lectura para todos; subida/edición/eliminación con permiso 'gestionar galeria')
    Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::middleware(['permission:gestionar galeria'])->group(function () {
        Route::get('/galleries/create', [GalleryController::class, 'create'])->name('galleries.create');
        Route::post('/galleries', [GalleryController::class, 'store'])->name('galleries.store');
        Route::get('/galleries/{gallery}/edit', [GalleryController::class, 'edit'])->name('galleries.edit');
        Route::put('/galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');
    });
    Route::get('/galleries/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');

    // Administración de Usuarios y Roles (exclusiva de Administrador)
    Route::middleware(['role:Administrador'])->group(function () {
        Route::resource('users', UserRoleController::class);
    });
});
