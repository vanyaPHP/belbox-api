<?php

declare(strict_types=1);


namespace App\Http\Controllers\V1\Routing;

use App\Enums\DeliveryType;
use App\Enums\ParcelStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Routing\ParcelApplicationResource;
use App\Models\Parcel;
use App\Services\Routing\LocationLoadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ParcelApplicationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $parcelApplications = Parcel::query()->with([
            'startLocation',
            'finishLocation',
        ])
        ->where('status', ParcelStatus::Created)
        ->paginate(15);

        return ParcelApplicationResource::collection($parcelApplications);
    }

    public function show(string $id, LocationLoadService $loadService): JsonResponse
    {
        $parcel = Parcel::query()->with(['startLocation', 'finishLocation'])->find($id);
        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found.',
            ], 404);
        }

        return response()->json([
            'parcel_application' => new ParcelApplicationResource($parcel),
            'location_load_info' => $loadService->getInfoForLocation($parcel->startLocation),
        ]);
    }

    public function approve(string $id): JsonResponse|Response
    {
        $parcel = Parcel::query()->find($id);
        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found.',
            ], 404);
        }

        if ($parcel->delivery_type === DeliveryType::PointDoor
                && ! request()->has('finish_location_id')
        ) {
            return response()->json([
                'error' => 'You must set finish location for point_door parcel deliveries.',
            ], 400);
        }
        
        $parcel->update([
            'status' => ParcelStatus::ReadyToAccept,
            'finish_location_id' => request()->input('finish_location_id'),
        ]);

        return response()->noContent();
    }

    public function reject(string $id): JsonResponse|Response
    {
        $parcel = Parcel::query()->find($id);
        if (! $parcel) {
            return response()->json([
                'error' => 'Parcel not found.',
            ], 404);
        }

        $parcel->update(['status' => ParcelStatus::Rejected]);

        return response()->noContent();
    }
}
