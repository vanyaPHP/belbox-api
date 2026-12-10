<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Routing\RoutingList;

/**
 * @mixin RoutingList
 */
class RoutingListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'assigned_driver' => $this->assigned_driver,
            'assigned_vehicle' => $this->assigned_vehicle,
            'starts_at' => $this->starts_at->format('Y-n-d H:i:s'),
            'end_at' => $this->ends_at->format('Y-m-d H:i:s'),
            'stops' => RoutingListStopResource::collection($this->whenLoaded('stops')),
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
