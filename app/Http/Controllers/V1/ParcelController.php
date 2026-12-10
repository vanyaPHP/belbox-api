<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Enums\Identity\Role;
use App\Enums\ParcelStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CalculatePriceRequest;
use App\Http\Requests\CreateParcelData;
use App\Http\Resources\ParcelResource;
use App\Models\Parcel;
use App\Services\Pricing\DTO\CalculateParcelPriceDTO;
use App\Services\Pricing\ParcelPriceCalculationService;
use Illuminate\Http\JsonResponse;

class ParcelController extends Controller
{
    public function calculatePrice(CalculatePriceRequest $request): JsonResponse
    {
        $calculateParcelPriceDto = CalculateParcelPriceDTO::fromRequest($request);
        if (!$calculateParcelPriceDto instanceof CalculateParcelPriceDTO) {
            return response()->json([
                'error' => $calculateParcelPriceDto,
            ], 400);
        }

        $calculationResult = app(ParcelPriceCalculationService::class)->calculate($calculateParcelPriceDto);

        return response()->json([
            'calculation_result' => $calculationResult,
        ]);
    }

    public function store(CreateParcelData $data): JsonResponse
    {
        if (! auth()->user()->hasRoles([Role::Customer->value, Role::BusinessCustomer->value])) {
            return response()->json([
                'You are not allowed to create parcels.',
            ], 403);
        }

        $data = $data->validated();
        $data['services'] = array_key_exists('services', $data) ? $data['services'] : [];

        $parcel = Parcel::query()->create([
            ...$data,
            'tracking_number' => Parcel::generateTrackingNumber(),
            'status' => ParcelStatus::Created,
            'sender_id' => auth()->user()->id,
        ])->load(['startLocation', 'currentLocation', 'finishLocation']);

        return response()->json(new ParcelResource($parcel), 201);
    }
}
