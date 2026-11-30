<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use App\Events\System\LocationDeleted;
use App\Http\Controllers\Controller;
use App\Http\Requests\System\CreateLocationData;
use App\Http\Requests\System\UpdateLocationData;
use App\Http\Resources\System\LocationResource;
use App\Models\System\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class LocationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Location::query();

        $locationStatus = LocationStatus::tryFrom($request->query('status', ''));
        if ($locationStatus instanceof LocationStatus) {
            $query->where('status', $locationStatus);
        }

        $locationType = LocationType::tryFrom($request->query('type', ''));
        if ($locationType instanceof LocationType) {
            $query->where('type', $locationType);
        }

        $number = $request->query('number', '');
        if ($number !== '') {
            $query->whereRaw('LOWER(number) LIKE ?', ["%$number%"]);
        }

        return LocationResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $location = Location::query()->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        return response()->json(new LocationResource($location));
    }

    public function store(CreateLocationData $data): JsonResponse
    {
        $location = Location::query()->create([
            ...$data->validated(),
            'status' => LocationStatus::Draft,
        ]);

        return response()->json(new LocationResource($location), 201);
    }

    public function update(string $id, UpdateLocationData $data): JsonResponse|Response
    {
        $location = Location::query()->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        $data = $data->validated();
        $updatingData = [];
        foreach ($data as $field => $value) {
            if ($value !== null) {
                $updatingData[$field] = match (true) {
                    $field === 'status' => LocationStatus::from($value),
                    $field === 'type' => LocationType::tryFrom($value),
                    default => $value,
                };
            }
        }

        $location->update($updatingData);

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $location = Location::query()->find($id);
        if (! $location) {
            return response()->json([
                'error' => 'Location not found.',
            ], 404);
        }

        LocationDeleted::dispatch($location->id);
        $location->delete();

        return response()->noContent();
    }
}
