<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use App\Enums\DeliveryType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Parcel;

/**
 * @mixin Parcel
 */
class ParcelAvailabilityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_id' => $this->original_id,
            'status' => $this->status->value,
            'delivery_type' => $this->delivery_type->value,
            'finish_location' => $this->whenLoaded('finishLocation', fn () => [
                'id' => $this->finishLocation->id,
                'number' => $this->finishLocation->number,
                'address' => [
                    'city' => $this->finishLocation->city,
                    'street' => $this->finishLocation->street,
                    'house_number' => $this->finishLocation->house_number,
                    'housing_number' => $this->finishLocation->housing_number,
                ],
            ]),
            'delivery_address' => $this->when($this->delivery_type === DeliveryType::PointDoor, fn () => [
                'city' => $this->city,
                'street' => $this->street,
                'house_number' => $this->house_number,
                'housing_number' => $this->housing_number,
                'apartment_number' => $this->apartment_number,
            ]),
            'weight_grams' => $this->weight_grams,
            'dimensions_sm' => [
                'length' => $this->length_sm,
                'width' => $this->width_sm,
                'height' => $this->height_sm,
            ],
        ];
    }
}
