<?php

use App\Enums\Identity\Permission;
use App\Http\Controllers\V1\System\AdditionalChargeController;
use App\Http\Controllers\V1\System\LocationController;
use App\Http\Controllers\V1\System\PackageTariffController;
use App\Http\Controllers\V1\System\StorageCellController;
use App\Http\Controllers\V1\System\TariffController;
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

    Route::prefix('/locations/{id}/storage-cells')
        ->name('locations.storage-cells.')
        ->controller(StorageCellController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadStorageCells->value])
                ->name('index');

            Route::get('/{storageCellId}', 'show')
                ->middleware(['has_permission:' . Permission::ReadStorageCells->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteStorageCells->value])
                ->name('store');

            Route::put('/{storageCellId}', 'update')
                ->middleware(['has_permission:' . Permission::WriteStorageCells->value])
                ->name('update');

            Route::delete('/{storageCellId}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteStorageCells->value])
                ->name('destroy');
        });

    Route::prefix('/tariffs')
        ->name('tariffs.')
        ->controller(TariffController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadTariffs->value])
                ->name('index');

            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadTariffs->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteTariffs->value])
                ->name('store');

            Route::put('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WriteTariffs->value])
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteTariffs->value])
                ->name('destroy');
        });

    Route::prefix('/additional-charges')
        ->name('additional-charges.')
        ->controller(AdditionalChargeController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadAdditionalCharges->value])
                ->name('index');

            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadAdditionalCharges->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteAdditionalCharges->value])
                ->name('store');

            Route::put('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WriteAdditionalCharges->value])
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteAdditionalCharges->value])
                ->name('destroy');
        });

    Route::prefix('/package-tariffs')
        ->name('package-tariffs.')
        ->controller(PackageTariffController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadPackageTariffs->value])
                ->name('index');

            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadPackageTariffs->value])
                ->name('show');

            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WritePackageTariffs->value])
                ->name('store');

            Route::put('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WritePackageTariffs->value])
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WritePackageTariffs->value])
                ->name('destroy');
        });
});
