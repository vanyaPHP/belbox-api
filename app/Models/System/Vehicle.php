<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\System\VehicleStatus;
use App\Models\Routing\RoutingList;
use Database\Factories\System\VehicleFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property string $id
 * @property VehicleStatus $status
 * @property string $make
 * @property string $model
 * @property string $plate_number
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 *
 * @property-read Collection<int, RoutingList> $name
 */
class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasUuids, HasFactory;

    protected $casts = [
        'status' => VehicleStatus::class,
    ];

    public function routingLists(): HasMany
    {
        return $this->hasMany(RoutingList::class, 'assigned_vehicle');
    }
}
