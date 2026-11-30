<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Enums\System\VehicleStatus;
use App\Events\System\VehicleDeleted;
use App\Http\Controllers\Controller;
use App\Http\Requests\System\CreateVehicleData;
use App\Http\Requests\System\UpdateVehicleData;
use App\Http\Resources\System\VehicleResource;
use App\Models\System\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VehicleController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Vehicle::query();

        $vehicleStatus = VehicleStatus::tryFrom($request->query('status', ''));
        if ($vehicleStatus instanceof VehicleStatus) {
            $query->where('status', $vehicleStatus);
        }

        $plateNumber = mb_strtolower(trim((string) $request->query('plate_number', '')));
        if ($plateNumber !== '') {
            $query->whereRaw('LOWER(plate_number) LIKE ?', ["%$plateNumber%"]);
        }

        return VehicleResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $vehicle = Vehicle::query()->find($id);
        if (! $vehicle) {
            return response()->json([
                'error' => 'Vehicle not found.',
            ], 404);
        }

        return response()->json(new VehicleResource($vehicle));
    }

    public function store(CreateVehicleData $data)
    {
        $vehicle = Vehicle::query()->create([
            ...$data->validated(),
            'status' => VehicleStatus::Draft,
        ]);

        return response()->json(new VehicleResource($vehicle), 201);
    }

    public function update(string $id, UpdateVehicleData $data): JsonResponse|Response
    {
        $vehicle = Vehicle::query()->find($id);
        if (! $vehicle) {
            return response()->json([
                'error' => 'Vehicle not found.',
            ], 404);
        }

        $data = $data->validated();
        $updatingData = [];
        foreach ($data as $field => $value) {
            if ($value !== null) {
                $updatingData[$field] = match (true) {
                    $field === 'status' => VehicleStatus::from($value),
                    default => $value,
                };
            }
        }

        $vehicle->update($updatingData);

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $vehicle = Vehicle::query()->find($id);
        if (! $vehicle) {
            return response()->json([
                'error' => 'Vehicle not found.',
            ], 404);
        }

        VehicleDeleted::dispatch($vehicle->id);
        $vehicle->delete();

        return response()->noContent();
    }
}
