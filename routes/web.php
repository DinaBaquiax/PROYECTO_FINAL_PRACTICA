<?php

use App\Http\Controllers\InicioController;
use App\Http\Controllers\PrecioServicioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReparacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/inicio');

Route::middleware('auth')->group(function () {
    Route::get('inicio', InicioController::class)->name('inicio');

    Route::resource('productos', ProductoController::class)->only(['create', 'store'])->middleware('rol');

    Route::middleware('rol:Atencion')->group(function () {
        Route::resource('productos', ProductoController::class)->except(['create', 'store']);
        Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('reportes', [ReporteController::class, 'index'])->name('reportes');
        Route::get('reportes/producto', [ReporteController::class, 'producto'])->name('reportes.producto');
        Route::get('reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
    });

    Route::middleware('rol:Atencion,Tecnico')->group(function () {
        Route::resource('reparaciones', ReparacionController::class)->parameters(['reparaciones' => 'reparacion']);
        Route::post('reparaciones/{reparacion}/servicio', [ReparacionController::class, 'servicio'])->name('reparaciones.servicio');
        Route::post('reparaciones/{reparacion}/repuesto', [ReparacionController::class, 'repuesto'])->name('reparaciones.repuesto');
        Route::patch('reparaciones/{reparacion}/estado', [ReparacionController::class, 'estado'])->name('reparaciones.estado');
        Route::get('precios', [PrecioServicioController::class, 'index'])->name('precios.index');
    });

    Route::resource('precios', PrecioServicioController::class)->except(['index', 'show'])->middleware('rol:Tecnico');
});

require __DIR__ . '/auth.php';