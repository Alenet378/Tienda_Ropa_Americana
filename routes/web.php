<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CarritoItemController;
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
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\OrdenController as AdminOrdenController;
use App\Http\Controllers\Admin\FacturaController as AdminFacturaController;
use App\Http\Controllers\FacturaClienteController;
use App\Http\Controllers\CheckoutController;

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




Route::middleware('auth')->group(function () {
    Route::get('/cart', [CarritoController::class, 'show'])->name('cart');
    Route::post('/carrito/items', [CarritoItemController::class, 'store'])->name('carrito.items.store');
    Route::get('/carrito/show', [CarritoItemController::class, 'show'])->name('carrito.show');
    Route::delete('/carrito/items/{carritoItem}', [CarritoItemController::class, 'destroy'])->name('carrito.items.destroy');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// Rutas de autenticación (solo invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Cerrar sesión y Perfil (cualquier usuario autenticado)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/mis-facturas/{factura}', [FacturaClienteController::class, 'imprimir'])->name('cliente.facturas.imprimir');
});

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CarritoController::class, 'show'])->name('cart');
});


// Rutas exclusivas de Administrador (SOLO Admin = 1)
Route::middleware('role:1')->group(function () {
    Route::get('/admin/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios.index');
    Route::post('/admin/usuarios', [UsuarioController::class, 'store'])->name('admin.usuarios.store');
    Route::put('/admin/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('admin.usuarios.update');
    Route::patch('/admin/usuarios/{usuario}/toggle-activo', [UsuarioController::class, 'toggleActivo'])->name('admin.usuarios.toggle');
});



//Ruta en la web--- Controllador que llama --- Nombre que sale en el controlador
// Rutas protegidas del panel administrativo (SOLO Admin = 1 y Empleado = 3)
Route::middleware(['auth', 'role:1,3'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard/rentabilidad', [DashboardController::class, 'rentabilidad'])->name('admin.dashboard.rentabilidad');

    // Crud de Prendas
    Route::get('/admin/prendas', [PrendaController::class, 'index'])->name('admin.prendas.index');
    Route::post('/admin/prendas', [PrendaController::class, 'store'])->name('admin.prendas.store');
    Route::put('/admin/prendas/{prenda}', [PrendaController::class, 'update'])->name('admin.prendas.update');
    Route::delete('/admin/prendas/{prenda}', [PrendaController::class, 'destroy'])->name('admin.prendas.destroy');

    // Crud de Fardos
    Route::get('/admin/fardos', [FardoController::class, 'index'])->name('admin.fardos.index');
    Route::post('/admin/fardos', [FardoController::class, 'store'])->name('admin.fardos.store');
    Route::put('/admin/fardos/{fardo}', [FardoController::class, 'update'])->name('admin.fardos.update');
    Route::delete('/admin/fardos/{fardo}', [FardoController::class, 'destroy'])->name('admin.fardos.destroy');

    // Crud de Marcas
    Route::get('/admin/marcas', [MarcaController::class, 'index'])->name('admin.marcas.index');
    Route::post('/admin/marcas', [MarcaController::class, 'store'])->name('admin.marcas.store');
    Route::put('/admin/marcas/{marca}', [MarcaController::class, 'update'])->name('admin.marcas.update');
    Route::delete('/admin/marcas/{marca}', [MarcaController::class, 'destroy'])->name('admin.marcas.destroy');

    // CRUD Condiciones
    Route::get('/admin/condiciones', [CondicionController::class, 'index'])->name('admin.condiciones.index');
    Route::post('/admin/condiciones', [CondicionController::class, 'store'])->name('admin.condiciones.store');
    Route::put('/admin/condiciones/{condicion}', [CondicionController::class, 'update'])->name('admin.condiciones.update');
    Route::delete('/admin/condiciones/{condicion}', [CondicionController::class, 'destroy'])->name('admin.condiciones.destroy');

    // CRUD Grupos de talla
    Route::get('/admin/grupos-talla', [GrupoTallaController::class, 'index'])->name('admin.grupos-talla.index');
    Route::post('/admin/grupos-talla', [GrupoTallaController::class, 'store'])->name('admin.grupos-talla.store');
    Route::put('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'update'])->name('admin.grupos-talla.update');
    Route::delete('/admin/grupos-talla/{grupoTalla}', [GrupoTallaController::class, 'destroy'])->name('admin.grupos-talla.destroy');

    // CRUD Proveedores
    Route::get('/admin/proveedores', [ProveedorController::class, 'index'])->name('admin.proveedores.index');
    Route::post('/admin/proveedores', [ProveedorController::class, 'store'])->name('admin.proveedores.store');
    Route::put('/admin/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('admin.proveedores.update');
    Route::delete('/admin/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('admin.proveedores.destroy');

    // CRUD Tipos de prenda
    Route::get('/admin/tipos-prenda', [TipoPrendaController::class, 'index'])->name('admin.tipos-prenda.index');
    Route::post('/admin/tipos-prenda', [TipoPrendaController::class, 'store'])->name('admin.tipos-prenda.store');
    Route::put('/admin/tipos-prenda/{tipoPrenda}', [TipoPrendaController::class, 'update'])->name('admin.tipos-prenda.update');
    Route::delete('/admin/tipos-prenda/{tipoPrenda}', [TipoPrendaController::class, 'destroy'])->name('admin.tipos-prenda.destroy');

    // CRUD Tallas
    Route::get('/admin/tallas', [TallaController::class, 'index'])->name('admin.tallas.index');
    Route::post('/admin/tallas', [TallaController::class, 'store'])->name('admin.tallas.store');
    Route::put('/admin/tallas/{talla}', [TallaController::class, 'update'])->name('admin.tallas.update');
    Route::delete('/admin/tallas/{talla}', [TallaController::class, 'destroy'])->name('admin.tallas.destroy');

    // Órdenes (solo lectura)
    Route::get('/admin/ordenes', [AdminOrdenController::class, 'index'])->name('admin.ordenes.index');
    Route::get('/admin/ordenes/{orden}', [AdminOrdenController::class, 'show'])->name('admin.ordenes.show');

    // Facturas (solo lectura)
    Route::get('/admin/facturas', [AdminFacturaController::class, 'index'])->name('admin.facturas.index');
    Route::get('/admin/facturas/{factura}', [AdminFacturaController::class, 'show'])->name('admin.facturas.show');
    Route::get('/admin/facturas/{factura}/imprimir', [AdminFacturaController::class, 'imprimir'])->name('admin.facturas.imprimir');


    // Rutas exclusivas de Administrador (SOLO Admin = 1)
    Route::middleware('role:1')->group(function () {
        // Aquí pondremos las rutas de /admin/usuarios (Pantalla 1.3)
    });
});