<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Vehicle
 */
class VehicleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'make' => $this->make,
            'model' => $this->model,
            'plate_number' => $this->plate_number,
            'created_at' => $this->created_at->utc(),
            'updated_at' => $this->updated_at->utc(),
        ];
    }
}
