<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use App\Enums\Routing\RoutingListStopItemAction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Routing\RoutingListStop;

/**
 * @mixin RoutingListStop
 */
class RoutingListStopResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order' => $this->order,
            'is_completed' => $this->is_completed,
            'location_id' => $this->location_id,
            'delivery_address' => $this->delivery_address,
            'shipment_items' => $this->whenLoaded(
                'items',
                fn () => RoutingListStopItemResource::collection(
                    $this->items->where('action', RoutingListStopItemAction::Shipment)->values(),
                ),
            ),
            'acceptance_items' => $this->whenLoaded(
                'items',
                fn () => RoutingListStopItemResource::collection(
                    $this->items->where('action', RoutingListStopItemAction::Acceptance)->values(),
                ),
            ),
        ];
    }
}
