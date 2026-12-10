<?php

use App\Enums\Identity\Permission;
use App\Http\Controllers\V1\PostalPoint\RoutingListController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('/routing-lists')
        ->name('routing-lists.')
        ->controller(RoutingListController::class)->group(function () {
            Route::get('/', 'index')
                ->middleware(['has_permission:' . Permission::ReadRoutingLists->value])
                ->name('index');
            Route::get('/{id}', 'show')
                ->middleware(['has_permission:' . Permission::ReadRoutingLists->value])
                ->name('show');
            Route::post('/{id}', 'process')
                ->middleware(['has_permission:' . Permission::WriteRoutingLists->value])
                ->name('process');
        });
});
