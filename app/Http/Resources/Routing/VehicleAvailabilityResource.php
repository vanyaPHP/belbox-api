<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use App\Models\System\Vehicle;

/**
 * @mixin Vehicle
 */
class VehicleAvailabilityResource extends JsonResource
{
    public function __construct(
        $resource,
        protected bool $isAvailable = true,
    ) {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'make' => $this->make,
            'model' => $this->model,
            'plate_number' => $this->plate_number,
            'is_available' => $this->isAvailable,
        ];
    }
}
