<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\DashboardController;
use Inertia\Inertia;

// Público
Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{auto}', [CatalogoController::class, 'show'])->name('catalogo.show');

Route::get('/', [CatalogoController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

// Cliente autenticado
Route::middleware('auth')->group(function () {
    Route::resource('citas', CitaController::class)->except('show');

    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos.index');
    Route::post('/favoritos/{auto}', [FavoritoController::class, 'toggle'])->name('favoritos.toggle');
});

// Administrador
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('autos', Admin\AutoController::class)->except('show');
    Route::resource('marcas', Admin\MarcaController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('modelos', Admin\ModeloController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/citas', [Admin\CitaController::class, 'index'])->name('citas.index');
    Route::patch('/citas/{cita}', [Admin\CitaController::class, 'update'])->name('citas.update');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn () => Inertia::render('Dashboard', [
        'esAdmin' => auth()->user()->esAdmin(),
    ]))->name('dashboard');
});

require __DIR__.'/settings.php';
