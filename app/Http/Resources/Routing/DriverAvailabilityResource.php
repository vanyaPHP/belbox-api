<?php

declare(strict_types=1);

namespace App\Http\Resources\Routing;

use App\Http\Resources\Routing\VehicleAvailabilityResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use App\Models\HR\Employee;

/**
 * @mixin Employee
 */
class DriverAvailabilityResource extends JsonResource
{
    public function __construct(
        $resource,
        protected ?VehicleAvailabilityResource $vehicle = null,
    ) {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->user->full_name,
            'vehicle' => $this->vehicle,
        ];
    }
}
