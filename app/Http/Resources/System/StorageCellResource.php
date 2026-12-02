<?php

declare(strict_types=1);

namespace App\Http\Resources\System;

use App\Models\System\StorageCell;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin StorageCell
 */
class StorageCellResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'location_id' => $this->location_id,
            'code' => $this->code,
            'type' => $this->type->value,
            'max_parcels' => $this->max_parcels,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at->format('Y-m-d'),
            'updated_at' => $this->updated_at->format('Y-m-d'),
        ];
    }
}
