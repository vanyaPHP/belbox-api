<?php

declare(strict_types=1);

namespace App\Services\Shared;

use App\Enums\ParcelStatus;
use App\Enums\System\LocationType;
use App\Models\Parcel;
use App\Models\Routing\RoutingListStop;
use App\Models\Routing\RoutingListStopItem;
use App\Models\System\Location;

final readonly class ParcelStatusResolutionService
{
    public function __construct(
        private readonly StorageCellService $storageCellService,
        private readonly ParcelStatusTransitionService $parcelStatusTransitionService,
    ) {}

    public function markAsShippedFromStop(RoutingListStopItem $item, RoutingListStop $stop): void
    {
        $parcel = Parcel::query()->find($item->parcel_id);
        if (! $parcel) {
            return;
        }

        $this->storageCellService->clear($parcel->current_cell_id);
        $parcel->update([
            'current_location_id' => null,
            'current_cell_id' => null
        ]);
        $this->parcelStatusTransitionService->transit(
            $parcel->status,
            $this->resolveStatusForShippedParcel($parcel, $stop),
        );
    }

    public function markAsAcceptedAtStop(RoutingListStopItem $item, RoutingListStop $stop, string $cellId)
    {
        $parcel = Parcel::query()->find($item->parcel_id);
        if (! $parcel) {
            return;
        }

        $this->storageCellService->occupy($cellId);
        $parcel->update([
            'current_location_id' => $stop->location_id,
            'current_cell_id' => $cellId,            
        ]);
        $this->parcelStatusTransitionService->transit(
            $parcel->status,
            $this->resolveStatusForAcceptedParcel($parcel, $stop),
        );
    }

    public function markAsLost(RoutingListStopItem $item): void
    {
        $parcel = Parcel::query()->find($item->parcel_id);
        if (! $parcel) {
            return;
        }

        $this->parcelStatusTransitionService->transit($parcel->status, ParcelStatus::Lost);
    }

    private function resolveStatusForShippedParcel(Parcel $parcel, RoutingListStop $shipmentStop): ParcelStatus
    {
        $location = Location::query()->find($shipmentStop->location_id);

        return match (true) {
            $parcel->start_location_id === $location->id => ParcelStatus::ShippedFromStartPoint,
            $parcel->finish_location_id === $location->id => ParcelStatus::IssuedToCourier,
            $location->type === LocationType::PostalPoint => ParcelStatus::ShippedFromTempPoint,
            $location->type === LocationType::Warehouse => ParcelStatus::ShippedFromWarehouse,
        };
    }

    private function resolveStatusForAcceptedParcel(Parcel $parcel, RoutingListStop $acceptanceStop): ParcelStatus
    {
        $location = Location::query()->find($acceptanceStop->location_id);

        return match (true) {
            $parcel->finish_location_id === $location->id => ParcelStatus::AcceptedAtFinishPoint,
            $location->type === LocationType::PostalPoint => ParcelStatus::AcceptedAtTempPoint,
            $location->type === LocationType::Warehouse => ParcelStatus::AcceptedAtWarehouse,
        };
    }
}
