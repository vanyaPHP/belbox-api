<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Enums\System\StorageCellType;
use App\Http\Controllers\Controller;
use App\Http\Policies\StorageCellPolicy;
use App\Http\Requests\System\CreateStorageCellData;
use App\Http\Requests\System\UpdateStorageCellData;
use App\Http\Resources\System\StorageCellResource;
use App\Models\System\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class StorageCellController extends Controller
{
    public function index(string $id, Request $request): JsonResponse|AnonymousResourceCollection
    {
        if (! StorageCellPolicy::canViewForLocation($id)) {
            return response()->json([
                'error' => 'You are not allowed to view storage cells for this location.',
            ], 403);
        }

        $code = $request->query('code', '');
        $type = StorageCellType::tryFrom($request->query('type', ''));
        $isActive = $request->has('is_active')
            ? $request->boolean('is_active')
            : null;

        $location = Location::query()->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $storageCells = $location->storageCells()
            ->when($code !== '', function (Builder $query) use ($code) {
                $query->whereRaw('LOWER(code) LIKE ?', ["%" . mb_strtolower($code) ."%"]);
            })
            ->when($type instanceof StorageCellType, function (Builder $query) use ($type) {
                $query->where('type', $type);
            })
            ->when($isActive !== null, function (Builder $query) use ($isActive) {
                $query->where('is_active', $isActive);
            })->paginate(15);

        return StorageCellResource::collection($storageCells);
    }

    public function show(string $id, string $storageCellId): JsonResponse
    {
        if (! StorageCellPolicy::canViewForLocation($id)) {
            return response()->json([
                'error' => 'You are not allowed to view storage cells for this location.',
            ], 403);
        }

        $location = Location::query()->with(['storageCells'])->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $storageCell = $location->storageCells->where('id', $storageCellId)->first();
        if (! $storageCell) {
            return response()->json([
                'error' => 'Storage cell not found.',
            ], 404);
        }

        return response()->json(new StorageCellResource($storageCell));
    }

    public function store(string $id, CreateStorageCellData $data): JsonResponse
    {
        if (! StorageCellPolicy::canCreate()) {
            return response()->json([
                'error' => 'You are not allowed to create storage cells for this location.',
            ], 403);
        }

        $location = Location::query()->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $storageCell = $location->storageCells()->create([
            ...$data->validated(),
            'is_active' => true,
        ]);

        return response()->json(new StorageCellResource($storageCell), 201);
    }

    public function update(string $id, string $storageCellId, UpdateStorageCellData $data): JsonResponse|Response
    {
        $location = Location::query()->with(['storageCells'])->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $storageCell = $location->storageCells->where('id', $storageCellId)->first();
        if (! $storageCell) {
            return response()->json([
                'error' => 'Storage cell not found.',
            ], 404);
        }

        if (! StorageCellPolicy::canUpdateForLocation($id, $data->validated())) {
            return response()->json([
                'error' => 'You are not allowed to update storage cells for this location.',
            ], 403);
        }

        $storageCell->update($data->validated());

        return response()->noContent();
    }

    public function destroy(string $id, string $storageCellId): JsonResponse|Response
    {
        $location = Location::query()->with(['storageCells'])->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $storageCell = $location->storageCells->where('id', $storageCellId)->first();
        if (! $storageCell) {
            return response()->json([
                'error' => 'Storage cell not found.',
            ], 404);
        }

        if (! $storageCell->is_active) {
            return response()->json([
                'error' => 'Storage cell has parcel and can not be deleted.',
            ], 422);
        }

        $storageCell->delete();

        return response()->noContent();
    }
}
