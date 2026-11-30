<?php

declare(strict_types=1);

namespace App\Enums\Identity;

enum Permission: string
{
    // HR
    case ReadEmployees = 'read:employees';
    case WriteEmployees = 'write:employees';
    case ReadHirings = 'read:hirings';
    case ApproveHirings = 'approve:hirings';
    case RejectHirings = 'reject:hirings';

    // System
    case ReadLocations = 'read:locations';
    case WriteLocations = 'write:locations';
    case ReadVehicles = 'read:vehicles';
    case WriteVehicles = 'write:vehicles';
}
