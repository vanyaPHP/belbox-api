<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\AdditionalCharge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AdditionalCharge
 */
class AdditionalChargeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'is_business' => $this->is_business,
            'service_type' => $this->service_type->value,
            'name' => $this->name,
            'calculation_type' => $this->calculation_type->value,
            'delivery_type' => $this->delivery_type?->value,
            'percentage_value' => $this->percentage_value,
            'price_cops' => $this->price_cops,
            'available_from' => $this->available_from->format('Y-m-d'),
            'available_to' => $this->available_to->format('Y-m-d'),
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
