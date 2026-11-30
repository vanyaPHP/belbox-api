<?php

declare(strict_types=1);

namespace App\Listeners\HR;

use App\Events\System\LocationDeleted;
use App\Events\System\VehicleDeleted;
use App\Models\HR\Employee;

class UpdateEmployeeMetadata
{
    public function handle(VehicleDeleted|LocationDeleted $event): void
    {
        [$fieldName, $columnName] = match (true) {
            $event instanceof VehicleDeleted => ['vehicleId', 'vehicle_id'],
            $event instanceof LocationDeleted => ['locationId', 'location_id'],
        };

        Employee::query()
            ->where("metadata->$columnName", $event->{$fieldName})
            ->update(["metadata->$columnName" => null]);
    }
}
