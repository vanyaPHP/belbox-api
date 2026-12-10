<?php

declare(strict_types=1);

namespace App\Services\Routing;

use App\Enums\Routing\RoutingListStatus;
use App\Enums\Routing\RoutingListStopItemAction;
use App\Http\Requests\Routing\CreateRoutingListData;
use App\Http\Requests\Routing\UpdateRoutingListData;
use App\Models\Routing\RoutingList;
use App\Models\Routing\RoutingListStop;
use App\Models\Routing\RoutingListStopItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final readonly class RoutingListService
{
    public function create(CreateRoutingListData $data): ?RoutingList
    {
        $data = $data->validated();
        try {
            return DB::transaction(function () use ($data): RoutingList {
                $routingList = RoutingList::query()->create([
                    'status' => RoutingListStatus::Created,
                    'assigned_driver' => $data['driver_id'],
                    'assigned_vehicle' => $data['vehicle_id'],
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'],
                ]);

                $this->insertStopsAndItems($routingList->id, $data['stops']);

                return $routingList->load(['stops.items']);
            });
        } catch (\Throwable $e) {
            Log::error('Failed to create routing list', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function update(RoutingList $routingList, UpdateRoutingListData $data): bool
    {
        $data = $data->validated();
        try {
            return DB::transaction(function () use ($routingList, $data): true {
                $fieldsToUpdate = [
                    'driver_id' => 'assigned_driver',
                    'vehicle_id' => 'assigned_vehicle',
                    'starts_at' => 'starts_at',
                    'ends_at' => 'ends_at',
                    ];
                $routingListUpdateData = [];
                foreach ($fieldsToUpdate as $fieldName => $columnName) {
                    if (array_key_exists($fieldName, $data)) {
                        $routingListUpdateData[$columnName] = $data[$fieldName];
                    }
                }
                if ($routingListUpdateData !== []) {
                    $routingList->update($routingListUpdateData);
                }

                if (array_key_exists('stops', $data)) {
                    $routingList->stops()->delete();
                    $this->insertStopsAndItems($routingList->id, $data['stops']);
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::error('Failed to update routing list', [
                'id' => $routingList->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function insertStopsAndItems(string $routingListId, array $stops): void
    {
        $now = now();
        $stopsToInsert = [];
        $stopItemsToInsert = [];

        foreach ($stops as $index => $stopData) {
            $stopId = Str::uuid()->toString();

            $stopsToInsert []= [
                'id' => $stopId,
                'routing_list_id' => $routingListId,
                'order' => $index + 1,
                'is_completed' => false,
                'location_id' => $stopData['location_id'] ?? null,
                'delivery_address' => $stopData['address'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            foreach ($stopData['shipment_parcels'] ?? [] as $parcelId) {
                $stopItemsToInsert []= [
                    'id' => Str::uuid()->toString(),
                    'routing_list_stop_id' => $stopId,
                    'parcel_id' => $parcelId,
                    'action' => RoutingListStopItemAction::Shipment->value,
                    'is_shipped' => false,
                    'is_accepted' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($stopData['acceptance_parcels'] ?? [] as $parcelId) {
                $stopItemsToInsert []= [
                    'id' => Str::uuid()->toString(),
                    'routing_list_stop_id' => $stopId,
                    'parcel_id' => $parcelId,
                    'action' => RoutingListStopItemAction::Acceptance->value,
                    'is_shipped' => false,
                    'is_accepted' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if ($stopsToInsert !== []) {
            RoutingListStop::query()->insert($stopsToInsert);
        }
        if ($stopItemsToInsert !== []) {
            RoutingListStopItem::query()->insert($stopItemsToInsert);
        }
    }
}
