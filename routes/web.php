<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Technician;
use App\Http\Controllers\Public\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ruta raíz → tracking
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('tracking.index'));

/*
|--------------------------------------------------------------------------
| Ruta pública — Consulta de estado sin autenticación
|--------------------------------------------------------------------------
*/

Route::prefix('seguimiento')->name('tracking.')->group(function () {
    Route::get('/',        [TrackingController::class, 'index'])->name('index');
    Route::post('/buscar', [TrackingController::class, 'search'])->name('search');
    Route::get('/{code}',  [TrackingController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Rutas del Administrador
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('usuarios', Admin\UserController::class)->except(['show']);

    Route::resource('clientes', Admin\CustomerController::class);
    Route::get('clientes/{customer}/historial', [Admin\CustomerController::class, 'history'])->name('clientes.history');

    Route::resource('equipos', Admin\EquipmentController::class);

    Route::resource('ordenes', Admin\ServiceOrderController::class)
        ->parameters(['ordenes' => 'orden']);
    Route::patch('ordenes/{orden}/asignar', [Admin\ServiceOrderController::class, 'assign'])->name('ordenes.assign');
    Route::patch('ordenes/{orden}/estado',  [Admin\ServiceOrderController::class, 'updateStatus'])->name('ordenes.status');

    Route::resource('ordenes.diagnostico', Admin\DiagnosticController::class)
        ->shallow()->only(['create', 'store', 'show', 'edit', 'update'])
        ->parameters(['ordenes' => 'orden']);

    Route::resource('ordenes.reparacion', Admin\RepairController::class)
        ->shallow()->only(['create', 'store', 'show', 'edit', 'update'])
        ->parameters(['ordenes' => 'orden']);

    Route::resource('ordenes.repuestos', Admin\PartController::class)
        ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['ordenes' => 'orden']);

    Route::resource('ordenes.manoobra', Admin\LaborController::class)
        ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['ordenes' => 'orden']);

    Route::get('ordenes/{orden}/costos',   [Admin\CostController::class, 'show'])->name('ordenes.costos.show');
    Route::patch('ordenes/{orden}/costos', [Admin\CostController::class, 'update'])->name('ordenes.costos.update');

    Route::resource('catalogo-repuestos', Admin\PartCatalogController::class);

    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/',          [Admin\ReportController::class, 'index'])->name('index');
        Route::get('/ordenes',   [Admin\ReportController::class, 'orders'])->name('orders');
        Route::get('/tecnicos',  [Admin\ReportController::class, 'technicians'])->name('technicians');
    });
});

/*
|--------------------------------------------------------------------------
| Rutas del Técnico
|--------------------------------------------------------------------------
*/

Route::prefix('tecnico')
    ->name('technician.')
    ->middleware(['auth', 'role:technician,admin'])
    ->group(function () {

    Route::get('/dashboard', [Technician\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('ordenes', Technician\ServiceOrderController::class)->only(['index']);

    Route::middleware('order.owner')->group(function () {

        Route::get('ordenes/{orden}', [Technician\ServiceOrderController::class, 'show'])->name('ordenes.show');

        Route::patch('ordenes/{orden}/estado', [Technician\ServiceOrderController::class, 'updateStatus'])->name('ordenes.status');

        Route::resource('ordenes.diagnostico', Technician\DiagnosticController::class)
            ->shallow()->only(['create', 'store', 'show', 'edit', 'update'])
            ->parameters(['ordenes' => 'orden']);

        Route::resource('ordenes.reparacion', Technician\RepairController::class)
            ->shallow()->only(['create', 'store', 'show', 'edit', 'update'])
            ->parameters(['ordenes' => 'orden']);

        Route::resource('ordenes.repuestos', Technician\PartController::class)
            ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['ordenes' => 'orden']);

        Route::resource('ordenes.manoobra', Technician\LaborController::class)
            ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['ordenes' => 'orden']);

        Route::get('ordenes/{orden}/costos', [Technician\CostController::class, 'show'])->name('ordenes.costos.show');
    });
});

require __DIR__.'/auth.php';
