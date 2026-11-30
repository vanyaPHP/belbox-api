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

        $isBusiness = $request->boolean('is_business', null);
        if ($isBusiness !== null) {
            $query->where('is_business', $isBusiness);
        }

        $minWeightGrams = $request->integer('min_weight_grams', null);
        if ($minWeightGrams !== null) {
            $query->where('min_weight_grams', '>=', $minWeightGrams);
        }

        $maxWeightGrams = $request->integer('max_weight_grams', null);
        if ($maxWeightGrams !== null) {
            $query->where('max_weight_grams', '<=', $maxWeightGrams);
        }

        $deliveryType = DeliveryType::tryFrom($request->query('delivery_type', ''));
        if ($deliveryType !== null) {
            $query->where('delivery_type', $deliveryType);
        }

        $availableFrom = $request->date('available_from', null);
        if ($availableFrom !== null) {
            $query->where('available_from', '>=', $availableFrom);
        }

        $availableTo = $request->date('available_to', null);
        if ($availableTo !== null) {
            $query->where('available_to', '<=', $availableTo);
        }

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
