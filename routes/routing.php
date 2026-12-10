<?php


use App\Enums\Identity\Permission;
use App\Http\Controllers\V1\Routing\AvailabilityController;
use App\Http\Controllers\V1\Routing\ParcelApplicationController;
use App\Http\Controllers\V1\Routing\RoutingListController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('/parcel-applications')
        ->name('parcel-applications.')
        ->controller(ParcelApplicationController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadParcelApplications->value])
                ->name('index');
            Route::get('{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadParcelApplications->value])
                ->name('show');
            Route::post('{id}/approve', 'approve')
                ->middleware(['has_permission:' . Permission::WriteParcelApplications->value])
                ->name('approve');
            Route::post('{id}/reject', 'reject')
                ->middleware(['has_permission:' . Permission::WriteParcelApplications->value])
                ->name('reject');
        });

    Route::prefix('/availability')
        ->name('availability.')
        ->controller(AvailabilityController::class)->group(function () {
            Route::get('/drivers', 'drivers')
                ->middleware(['has_permission:' . Permission::ReadAvailability->value])
                ->name('drivers');
            Route::get('/vehicles', 'vehicles')
                ->middleware(['has_permission:' . Permission::ReadAvailability->value])
                ->name('vehicles');
            Route::get('/parcels', 'parcels')
                ->middleware(['has_permission:' . Permission::ReadAvailability->value])
                ->name('parcels');
        });

    Route::prefix('/routing-lists')
        ->name('routing-lists.')
        ->controller(RoutingListController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadRoutingLists->value])
                ->name('index');
            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadRoutingLists->value])
                ->name('show');
            Route::post('/', 'store')
                ->middleware(['has_permission:' . Permission::WriteRoutingLists->value])
                ->name('store');
            Route::post('/{id}', 'update')
                ->middleware(['has_permission:' . Permission::WriteRoutingLists->value])
                ->name('update');
            Route::post('/{id}', 'destroy')
                ->middleware(['has_permission:' . Permission::WriteRoutingLists->value])
                ->name('destroy');
        });
});
