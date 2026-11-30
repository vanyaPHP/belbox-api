<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\System\CreateAdditionalChargeData;
use App\Http\Requests\System\UpdateAdditionalChargeData;
use App\Http\Resources\System\AdditionalChargeResource;
use App\Models\System\AdditionalCharge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class AdditionalChargeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = AdditionalCharge::query();

        if ($request->filled('is_business')) {
            $query->where('is_business', $request->boolean('is_business'));
        }

        $search = mb_strtolower(trim((string) $request->query('search', '')));
        if ($search !== '') {
            $query->whereRaw('LOWER(name) LIKE ?', ["%$search%"]);
        }

        $deliveryType = DeliveryType::tryFrom($request->query('delivery_type', ''));
        if ($deliveryType !== null) {
            $query->where('delivery_type', $deliveryType);
        }

        $calculationType = CalculationType::tryFrom($request->query('calculation_type', ''));
        if ($calculationType !== null) {
            $query->where('calculation_type', $calculationType);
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

        $query->orderBy('is_business')->orderBy('name')->orderBy('available_from');

        return AdditionalChargeResource::collection($query->paginate(15));
    }

    public function show(string $id): JsonResponse
    {
        $additionalCharge = AdditionalCharge::query()->find($id);
        if (! $additionalCharge) {
            return response()->json([
                'error' => 'Additional charge not found.',
            ], 404);
        }

        return response()->json(new AdditionalChargeResource($additionalCharge));
    }

    public function store(CreateAdditionalChargeData $data): JsonResponse
    {
        $additionalCharge = AdditionalCharge::query()->create($data->validated());

        return response()->json(new AdditionalChargeResource($additionalCharge), 201);
    }

    public function update(string $id, UpdateAdditionalChargeData $data): JsonResponse|Response
    {
        $additionalCharge = AdditionalCharge::query()->find($id);
        if (! $additionalCharge) {
            return response()->json([
                'error' => 'Additional charge not found.',
            ], 404);
        }

        $additionalCharge->update($data->validated());

        return response()->noContent();
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $additionalCharge = AdditionalCharge::query()->find($id);
        if (! $additionalCharge) {
            return response()->json([
                'error' => 'Additional charge not found.',
            ], 404);
        }

        $additionalCharge->delete();

        return response()->noContent();
    }
}
