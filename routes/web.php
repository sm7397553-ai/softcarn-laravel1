<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TipoMedidaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use App\Http\Middleware\RolMiddleware;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('inicio');

// ---------- Invitados ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/recuperar', [AuthController::class, 'showForgot'])->name('recuperar');
    Route::post('/recuperar', [AuthController::class, 'forgot'])->middleware('throttle:5,1');
});

// ---------- Autenticados ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ambos roles
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/vencer', [ProductoController::class, 'vencer'])->name('vencer');
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');

    // Solo cajero (HU-07, HU-09, HU-10, HU-11)
    Route::middleware(RolMiddleware::class . ':cajero')->group(function () {
        Route::get('/ventas/nueva', [VentaController::class, 'create'])->name('ventas.create');
        Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
        Route::get('/inventario/entrada', [InventarioController::class, 'create'])->name('inventario.create');
        Route::post('/inventario/entrada', [InventarioController::class, 'store'])->name('inventario.store');
    });

    Route::get('/ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show')->whereNumber('venta');

    // Solo administrador
    Route::middleware(RolMiddleware::class . ':administrador')->group(function () {
        Route::resource('categorias', CategoriaController::class)->except(['create', 'show'])
            ->parameters(['categorias' => 'categoria']);
        Route::resource('tipos-medida', TipoMedidaController::class)->except(['create', 'show'])
            ->parameters(['tipos-medida' => 'tipos_medida']);
        Route::resource('productos', ProductoController::class)->only(['store', 'edit', 'update', 'destroy']);
        Route::resource('clientes', ClienteController::class)->except(['create', 'show']);
        Route::resource('usuarios', UsuarioController::class)->only(['index', 'store', 'edit', 'update'])
            ->parameters(['usuarios' => 'usuario']);
        Route::patch('/usuarios/{usuario}/estado', [UsuarioController::class, 'toggle'])->name('usuarios.toggle');

        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/ventas.csv', [ReporteController::class, 'csv'])->name('reportes.csv');
    });
});
