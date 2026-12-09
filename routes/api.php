<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrendaApiController;

Route::prefix('v1')->group(function () {


    Route::get('/prendas', [PrendaApiController::class, 'index']);

    Route::get('/prendas/recientes', [PrendaApiController::class, 'recientes']);


    Route::get('/prendas/{id}', [PrendaApiController::class, 'show']);


    Route::get('/prendas/{id}/imagenes', [PrendaApiController::class, 'imagenes']);

    

});