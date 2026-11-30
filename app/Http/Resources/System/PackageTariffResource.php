<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\PackageTariff;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PackageTariff
 */
class PackageTariffResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'is_business' => $this->is_business,
            'name' => $this->name,
            'subtitle' => $this->subtitle,
            'price_cops' => $this->price_cops,
            'available_from' => $this->available_from->format('Y-m-d'),
            'available_to' => $this->available_to->format('Y-m-d'),
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
