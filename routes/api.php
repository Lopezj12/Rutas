<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RutaController;

Route::prefix('rutas')->group(function () {
    Route::post('/calcular', [RutaController::class, 'calcular']);
    Route::get('/',           [RutaController::class, 'index']);
    Route::get('/{id}',      [RutaController::class, 'show']);
});