<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Http\Resources\System\LocationResource;
use App\Models\Parcel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Parcel
 */
class ParcelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_id' => $this->original_id,
            'status' => $this->status->value,
            'tracking_number' => $this->tracking_number,
            'receiver_full_name' => $this->receiver_full_name,
            'receiver_phone_number' => $this->receiver_phone_number,
            'receiver_email' => $this->receiver_email,
            'weight_grams' => $this->weight_grams,
            'length_sm' => $this->length_sm,
            'width_sm' => $this->width_sm,
            'height_sm' => $this->height_sm,
            'delivery_type' => $this->delivery_type->value,
            'start_location' => new LocationResource($this->startLocation),
            'current_location' => new LocationResource($this->currentLocation),
            'finish_location' => new LocationResource($this->finishLocation),
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'housing_number' => $this->housing_number,
            'apartment_number' => $this->apartment_number,
            'shipment_payer' => $this->shipment_payer->value,
            'cash_on_delivery_payer' => $this->cash_on_delivery_payer->value,
            'services' => $this->services,
            'accepted_at' => $this->accepted_at?->format('Y-m-d H:i:s'),
            'issued_at' => $this->issued_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d'),
            'updated_at' => $this->updated_at?->format('Y-m-d'),
        ];
    }
}
