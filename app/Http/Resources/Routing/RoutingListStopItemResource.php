<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Routing\RoutingListStopItem;

/**
 * @mixin RoutingListStopItem
 */
class RoutingListStopItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parcel_id' => $this->parcel_id,
            'action' => $this->action->value,
            'is_shipped' => $this->is_shipped,
            'is_accepted' => $this->is_accepted,
        ];
    }
}
