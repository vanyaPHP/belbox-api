<?php

declare(strict_types=1);

namespace App\Enums\System;

enum LocationType: string
{
    case PostalPoint = 'postal_point';
    case Warehouse = 'warehouse';
}
