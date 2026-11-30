<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\System\VehicleStatus;
use Database\Factories\System\VehicleFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property VehicleStatus $status
 * @property string $make
 * @property string $model
 * @property string $plate_number
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 */
class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasUuids, HasFactory;

    protected $casts = [
        'status' => VehicleStatus::class,
    ];
}
