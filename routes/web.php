<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PrendaController;

// Ruta default para el home
Route::get('/', function () {
    return view('modulo2.home');
});

// Ruta para la busqueda de prendas
Route::get('/buscar-prendas', [PrendaController::class, 'buscar'])
    ->name('prendas.buscar');

    // Rutas de autenticación (solo invitados)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login']);
    });

    // Cerrar sesión
    Route::post('/logout', [LoginController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    


        //Ruta en la web--- Controllador que llama --- Nombre que sale en el controlador
        // Rutas protegidas del panel administrativo
    Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    });
