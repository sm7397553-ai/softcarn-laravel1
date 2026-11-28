<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ClienteApiController;
use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\Api\ReporteApiController;
use App\Http\Controllers\Api\VentaApiController;
use App\Http\Middleware\RolMiddleware;
use Illuminate\Support\Facades\Route;

/*
| API REST SoftCarn — autenticación por token (Laravel Sanctum). Prefijo /api
| Enviar siempre:  Accept: application/json   y   Authorization: Bearer <token>
*/
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    // GET (ambos roles)
    Route::get('/productos', [ProductoApiController::class, 'index']);
    Route::get('/productos/{producto}', [ProductoApiController::class, 'show'])->whereNumber('producto');
    Route::get('/clientes', [ClienteApiController::class, 'index']);
    Route::get('/ventas', [VentaApiController::class, 'index']);
    Route::get('/ventas/{venta}', [VentaApiController::class, 'show'])->whereNumber('venta');
    Route::get('/vencer', [ProductoApiController::class, 'vencer']);

    // POST venta: solo cajero
    Route::post('/ventas', [VentaApiController::class, 'store'])->middleware(RolMiddleware::class . ':cajero');

    // POST / PUT / DELETE: solo administrador
    Route::middleware(RolMiddleware::class . ':administrador')->group(function () {
        Route::post('/productos', [ProductoApiController::class, 'store']);
        Route::put('/productos/{producto}', [ProductoApiController::class, 'update'])->whereNumber('producto');
        Route::delete('/productos/{producto}', [ProductoApiController::class, 'destroy'])->whereNumber('producto');

        Route::post('/clientes', [ClienteApiController::class, 'store']);
        Route::put('/clientes/{cliente}', [ClienteApiController::class, 'update'])->whereNumber('cliente');
        Route::delete('/clientes/{cliente}', [ClienteApiController::class, 'destroy'])->whereNumber('cliente');

        Route::get('/reportes/ventas', [ReporteApiController::class, 'ventas']);
    });
});
