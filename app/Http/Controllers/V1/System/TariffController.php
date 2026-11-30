<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Enums\DeliveryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\System\CreateTariffData;
use App\Http\Requests\System\UpdateTariffData;
use App\Http\Resources\System\TariffResource;
use App\Models\System\Tariff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TariffController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Tariff::query();

        if ($request->filled('is_business')) {
            $query->where('is_business', $request->boolean('is_business'));
        }

        if ($request->filled('min_weight_grams')) {
            $query->where('min_weight_grams', '>=', $request->integer('min_weight_grams'));
        }

        if ($request->filled('max_weight_grams')) {
            $query->where('max_weight_grams', '<=', $request->integer('max_weight_grams'));
        }

        $deliveryType = DeliveryType::tryFrom($request->query('delivery_type', ''));
        if ($deliveryType !== null) {
            $query->where('delivery_type', $deliveryType);
        }

        $availableFrom = $request->date('available_from');
        if ($availableFrom !== null) {
            $query->where('available_from', '>=', $availableFrom);
        }

        $availableTo = $request->date('available_to');
        if ($availableTo !== null) {
            $query->where('available_to', '<=', $availableTo);
        }

        $activeOn = $request->date('active_on');
        if ($activeOn !== null) {
            $query->whereDate('available_from', '<=', $activeOn)->whereDate('available_to', '>=', $activeOn);
        }

        $query->orderBy('is_business')
            ->orderBy('delivery_type')
            ->orderBy('min_weight_grams')
            ->orderBy('available_from');

        return TariffResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $tariff = Tariff::query()->find($id);
        if (! $tariff) {
            return response()->json([
                'error' => 'Tariff not found.',
            ], 404);
        }

        return response()->json(new TariffResource($tariff));
    }

    public function store(CreateTariffData $data): JsonResponse
    {
        $tariff = Tariff::query()->create($data->validated());

        return response()->json(new TariffResource($tariff), 201);
    }

    public function update(string $id, UpdateTariffData $data): JsonResponse|Response
    {
        $tariff = Tariff::query()->find($id);
        if (! $tariff) {
            return response()->json([
                'error' => 'Tariff not found.',
            ], 404);
        }

        $data = $data->validated();
        $updatingData = [];

        foreach ($data as $name => $value) {
            if ($value !== null) {
                $updatingData[$name] = match (true) {
                    $name === 'delivery_type' => DeliveryType::from($value),
                    default => $value,
                };
            }
        }

        $tariff->update($updatingData);

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $tariff = Tariff::query()->find($id);
        if (! $tariff) {
            return response()->json([
                'error' => 'Tariff not found.',
            ], 404);
        }

        $tariff->delete();

        return response()->noContent();
    }
}
