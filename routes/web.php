<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\PrendaController;
use App\Http\Controllers\PrendaControllerG;
use App\Http\Controllers\Admin\FardoController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\CondicionController;
use App\Http\Controllers\Admin\GrupoTallaController;
use App\Http\Controllers\Admin\TallaController;
use App\Http\Controllers\Admin\ProveedorController;
use App\Http\Controllers\Admin\TipoPrendaController;
use App\Http\Controllers\Auth\RegisterController;

// Ruta default para el home
Route::get('/', [PrendaControllerG::class, 'home'])->name('home');

// Ruta para la busqueda de prendas
Route::get('/buscar-prendas', [PrendaControllerG::class, 'buscar'])
    ->name('prendas.buscar');

Route::get('/catalogo', [PrendaControllerG::class, 'catalogo'])
    ->name('prendas.catalogo');

Route::get('/catalogo-prendas', [PrendaControllerG::class, 'filtrarCatalogo'])
    ->name('prendas.catalogo.filtrar');
// Ruta de detalles de prendas
Route::get('/prenda/{prenda}', [PrendaControllerG::class, 'detalle'])
    ->name('prendas.detalle');


    

    // Rutas de autenticación (solo invitados)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login']);

        Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [RegisterController::class, 'register']);
    });

    // Cerrar sesión
    Route::post('/logout', [LoginController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');




//Ruta en la web--- Controllador que llama --- Nombre que sale en el controlador
// Rutas protegidas del panel administrativo
Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/prendas', [PrendaController::class, 'index'])->name('admin.prendas.index');
    Route::get('/admin/fardos', [FardoController::class, 'index'])->name('admin.fardos.index');
    Route::get('/admin/marcas', [MarcaController::class, 'index'])->name('admin.marcas.index');
    Route::get('/admin/condiciones', [CondicionController::class, 'index'])->name('admin.condiciones.index');
    Route::get('/admin/grupos-talla', [GrupoTallaController::class, 'index'])->name('admin.grupos-talla.index');
    Route::get('/admin/tallas', [TallaController::class, 'index'])->name('admin.tallas.index');
    Route::get('/admin/tipos-prenda', [TipoPrendaController::class, 'index'])->name('admin.tipos-prenda.index');
    Route::get('/admin/proveedores', [ProveedorController::class, 'index'])->name('admin.proveedores.index');
});
