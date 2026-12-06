<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrendaApiController;

Route::prefix('v1')->group(function () {

    // Listar todas las prendas
    Route::get('/prendas', [PrendaApiController::class, 'index']);

    Route::get('/prendas/recientes', [PrendaApiController::class, 'recientes']);

    // Consultar una prenda específica
    Route::get('/prendas/{id}', [PrendaApiController::class, 'show']);

    // Consultar las imágenes de una prenda
    Route::get('/prendas/{id}/imagenes', [PrendaApiController::class, 'imagenes']);

    

});