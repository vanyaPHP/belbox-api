<?php

declare(strict_types=1);

namespace App\Enums;

enum DeliveryType: string
{
    case PointPoint = 'point_point';
    case PointDoor = 'point_door';
}
