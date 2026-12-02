<?php


use App\Enums\Identity\Permission;
use App\Http\Controllers\V1\Routing\ParcelApplicationController;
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
});
