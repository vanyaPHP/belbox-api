<?php

declare(strict_types=1);

namespace App\Enums\System;

enum VehicleStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Maintenance = 'maintenance';
    case Inactive = 'inactive';
}
