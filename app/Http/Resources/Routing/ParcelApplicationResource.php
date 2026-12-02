<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use App\Http\Resources\System\LocationResource;
use App\Models\Parcel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Parcel
 */
class ParcelApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'weight_grams' => $this->weight_grams,
            'length_sm' => $this->length_sm,
            'width_sm' => $this->width_sm,
            'height_sm' => $this->height_sm,
            'start_location' => new LocationResource($this->startLocation),
            'finish_location' => new LocationResource($this->finishLocation),
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'housing_number' => $this->housing_number,
            'apartment_number' => $this->apartment_number,
        ];
    }
}
