<?php

use App\Http\Controllers\Api\ClienteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - v1
|--------------------------------------------------------------------------
| Endpoints RESTful para la gestión de Clientes.
| Sprint 1 - EVA Sumativa Nº 2.
*/

Route::prefix('v1')->group(function () {
    Route::get('/clientes',      [ClienteController::class, 'index']);
    Route::post('/clientes',     [ClienteController::class, 'store']);
    Route::get('/clientes/{id}', [ClienteController::class, 'show'])->whereNumber('id');
});
