<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\Tariff;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tariff
 */
class TariffResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'is_business' => $this->is_business,
            'min_weight_grams' => $this->min_weight_grams,
            'max_weight_grams' => $this->max_weight_grams,
            'price_cops' => $this->price_cops,
            'delivery_type' => $this->delivery_type->value,
            'available_from' => $this->available_from->format('Y-m-d'),
            'available_to' => $this->available_to->format('Y-m-d'),
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
