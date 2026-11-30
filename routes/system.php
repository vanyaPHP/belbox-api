<?php

use App\Enums\Identity\Permission;
use App\Http\Controllers\V1\System\LocationController;
use App\Http\Controllers\V1\System\VehicleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('/vehicles')
        ->name('vehicles.')
        ->controller(VehicleController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadVehicles->value])
                ->name('index');

            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadVehicles->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteVehicles->value])
                ->name('store');

            Route::put('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WriteVehicles->value])
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteVehicles->value])
                ->name('destroy');
        });

    Route::prefix('/locations')
        ->name('locations.')
        ->controller(LocationController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadLocations->value])
                ->name('index');

            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadLocations->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteLocations->value])
                ->name('store');

            Route::put('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WriteLocations->value])
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteLocations->value])
                ->name('destroy');
        });
});
