<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\Location;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Location
 */
class LocationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'type' => $this->type->value,
            'number' => $this->number,
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'housing_number' => $this->housing_number,
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
