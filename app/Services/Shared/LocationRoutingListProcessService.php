<?php

declare(strict_types=1);

namespace App\Services\Shared;

use App\Enums\Routing\RoutingListStatus;
use App\Models\Routing\RoutingListStop;
use App\Models\Routing\RoutingListStopItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final readonly class LocationRoutingListProcessService
{
    public function __construct(
        private readonly ParcelStatusResolutionService $parcelStatusResolutionService,
    ) {}

    public function process(RoutingListStop $routingListStop, array $processData): bool
    {
        try {
            return DB::transaction(function () use ($routingListStop, $processData): true {
                $shippedParcelIds = collect($processData['shipment_items'] ?? []);
                $acceptedItemsMap = collect($processData['acceptance_items'] ?? [])
                    ->pluck('cell_id', 'parcel_id');

                $stopShipmentItems = $routingListStop->shipmentItems()->get();
                /** @var RoutingListStopItem $item */
                foreach ($stopShipmentItems as $item) {
                    if ($shippedParcelIds->contains($item->parcel_id)) {
                        $item->update(['is_shipped' => true]);
                        $this->parcelStatusResolutionService->markAsShippedFromStop(
                            $item,
                            $routingListStop,
                        );
                    } else {
                        $this->parcelStatusResolutionService->markAsLost($item);
                    }
                }

                $stopAcceptanceItems = $routingListStop->acceptanceItems()->get();
                foreach ($stopAcceptanceItems as $item) {
                    if ($acceptedItemsMap->has($item->parcel_id)) {
                        $item->update(['is_accepted' => true]);
                        $this->parcelStatusResolutionService->markAsAcceptedAtStop(
                            $item,
                            $routingListStop,
                            $acceptedItemsMap->get($item->parcel_id),
                        );
                    } else {
                        $this->parcelStatusResolutionService->markAsLost($item);
                    }
                }

                $routingListStop->update(['is_completed' => true]);
                $routingListStop->routingList()
                    ->whereDoesntHave('stops', fn (Builder $query) => $query->where('is_completed', false))
                    ->update(['status' => RoutingListStatus::Completed]);

                return true;
            });
        } catch (\Throwable $e) {
            Log::error('Failed to process routing list', [
                'routing_list_id' => $routingListStop->routing_list_id,
                'stop_id' => $routingListStop->id,
            ]);

            return false;
        }
    }
}
