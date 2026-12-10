<?php

declare(strict_types=1);

namespace App\Http\Resources\Shared;

use App\Enums\Routing\RoutingListStopItemAction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Routing\RoutingListStopItem;
use App\Models\System\StorageCell;

/**
 * @mixin RoutingListStopItem
 */
class LocationRoutingListStopItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var RoutingListStopItem $stopItem */
        $stopItem = $this->resource;
        $stopItem->load(['parcel.currentCell']);
        /** @var StorageCell $currentCell */
        $currentCell = $this->parcel->currentCell;

        return [
            'id' => $this->id,
            'parcel_id' => $this->parcel_id,
            'action' => $this->action->value,
            'cell' => ($this->action === RoutingListStopItemAction::Shipment && $currentCell)
                ? [
                    'id' => $currentCell->id,
                    'code' => $currentCell->code,
                    'type' => $currentCell->type->value,
                ] : null,
        ];
    }
}
