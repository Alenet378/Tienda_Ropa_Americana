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

    // Crud de Prendas
    Route::get('/admin/prendas', [PrendaController::class, 'index'])->name('admin.prendas.index');
    Route::get('/admin/prendas/crear', [PrendaController::class, 'create'])->name('admin.prendas.create');
    Route::post('/admin/prendas', [PrendaController::class, 'store'])->name('admin.prendas.store');
    Route::get('/admin/prendas/{prenda}/editar', [PrendaController::class, 'edit'])->name('admin.prendas.edit');
    Route::put('/admin/prendas/{prenda}', [PrendaController::class, 'update'])->name('admin.prendas.update');
    Route::delete('/admin/prendas/{prenda}', [PrendaController::class, 'destroy'])->name('admin.prendas.destroy');

    // Crud de Fardos
    Route::get('/admin/fardos', [FardoController::class, 'index'])->name('admin.fardos.index');
    Route::get('/admin/fardos/crear', [FardoController::class, 'create'])->name('admin.fardos.create');
    Route::post('/admin/fardos', [FardoController::class, 'store'])->name('admin.fardos.store');
    Route::get('/admin/fardos/{fardo}/editar', [FardoController::class, 'edit'])->name('admin.fardos.edit');
    Route::put('/admin/fardos/{fardo}', [FardoController::class, 'update'])->name('admin.fardos.update');
    Route::delete('/admin/fardos/{fardo}', [FardoController::class, 'destroy'])->name('admin.fardos.destroy');

    //Crud de Marcas

    Route::get('/admin/marcas', [MarcaController::class, 'index'])->name('admin.marcas.index');
    Route::post('/admin/marcas', [MarcaController::class, 'store'])->name('admin.marcas.store');
    Route::put('/admin/marcas/{marca}', [MarcaController::class, 'update'])->name('admin.marcas.update');
    Route::delete('/admin/marcas/{marca}', [MarcaController::class, 'destroy'])->name('admin.marcas.destroy');

    // CRUD Condiciones
    Route::get('/admin/condiciones', [CondicionController::class, 'index'])->name('admin.condiciones.index');
    Route::post('/admin/condiciones', [CondicionController::class, 'store'])->name('admin.condiciones.store');
    Route::put('/admin/condiciones/{condicion}', [CondicionController::class, 'update'])->name('admin.condiciones.update');
    Route::delete('/admin/condiciones/{condicion}', [CondicionController::class, 'destroy'])->name('admin.condiciones.destroy');

    //  CRUD Grupos de talla
    Route::get('/admin/grupos-talla', [GrupoTallaController::class, 'index'])->name('admin.grupos-talla.index');
    Route::post('/admin/grupos-talla', [GrupoTallaController::class, 'store'])->name('admin.grupos-talla.store');
    Route::put('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'update'])->name('admin.grupos-talla.update');
    Route::delete('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'destroy'])->name('admin.grupos-talla.destroy');

    // CRUD Proveedores
    Route::get('/admin/proveedores', [ProveedorController::class, 'index'])->name('admin.proveedores.index');
    Route::post('/admin/proveedores', [ProveedorController::class, 'store'])->name('admin.proveedores.store');
    Route::put('/admin/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('admin.proveedores.update');
    Route::delete('/admin/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('admin.proveedores.destroy');

    //  CRUD Tipos de prenda
    Route::get('/admin/tipos-prenda', [TipoPrendaController::class, 'index'])->name('admin.tipos-prenda.index');
    Route::post('/admin/tipos-prenda', [TipoPrendaController::class, 'store'])->name('admin.tipos-prenda.store');
    Route::put('/admin/tipos-prenda/{tipoPrenda}', [TipoPrendaController::class, 'update'])->name('admin.tipos-prenda.update');
    Route::delete('/admin/tipos-prenda/{tipoPrenda}', [TipoPrendaController::class, 'destroy'])->name('admin.tipos-prenda.destroy');

    //  CRUD Tallas
    Route::get('/admin/tallas', [TallaController::class, 'index'])->name('admin.tallas.index');
    Route::post('/admin/tallas', [TallaController::class, 'store'])->name('admin.tallas.store');
    Route::put('/admin/tallas/{talla}', [TallaController::class, 'update'])->name('admin.tallas.update');
    Route::delete('/admin/tallas/{talla}', [TallaController::class, 'destroy'])->name('admin.tallas.destroy');

    //  CRUD Grupos de talla
    Route::get('/admin/grupos-talla', [GrupoTallaController::class, 'index'])->name('admin.grupos-talla.index');
    Route::post('/admin/grupos-talla', [GrupoTallaController::class, 'store'])->name('admin.grupos-talla.store');
    Route::put('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'update'])->name('admin.grupos-talla.update');
    Route::delete('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'destroy'])->name('admin.grupos-talla.destroy');

    // Rutas de Movimiento
    Route::get('/admin/fardos', [FardoController::class, 'index'])->name('admin.fardos.index');
    Route::get('/admin/marcas', [MarcaController::class, 'index'])->name('admin.marcas.index');
    Route::get('/admin/condiciones', [CondicionController::class, 'index'])->name('admin.condiciones.index');
    Route::get('/admin/grupos-talla', [GrupoTallaController::class, 'index'])->name('admin.grupos-talla.index');
    Route::get('/admin/tallas', [TallaController::class, 'index'])->name('admin.tallas.index');
    Route::get('/admin/tipos-prenda', [TipoPrendaController::class, 'index'])->name('admin.tipos-prenda.index');
    Route::get('/admin/proveedores', [ProveedorController::class, 'index'])->name('admin.proveedores.index');
});