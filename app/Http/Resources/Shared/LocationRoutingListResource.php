<?php

declare(strict_types=1);

namespace App\Http\Resources\Shared;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Routing\RoutingList;

/**
 * @mixin RoutingList
 */
class LocationRoutingListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $stopItems = $this->whenLoaded('stops', function () {
            return $this->stops->flatMap->items;
        }, collect());

        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'starts_at' => $this->starts_at,
            'stop_items' => LocationRoutingListStopItemResource::collection($stopItems),
        ];
    }
}
