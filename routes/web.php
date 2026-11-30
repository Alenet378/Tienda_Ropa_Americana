<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('modulo2.home');
});

        //Ruta en la web--- Controllador que llama --- Nombre que sale en el controlador
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

