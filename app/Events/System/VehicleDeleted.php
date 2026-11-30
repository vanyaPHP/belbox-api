<?php

declare(strict_types=1);

namespace App\Events\System;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VehicleDeleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly string $vehicleId,
    ) {}
}
