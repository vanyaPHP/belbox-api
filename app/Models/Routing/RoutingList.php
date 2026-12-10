<?php

declare(strict_types=1);

namespace App\Models\Routing;

use App\Models\HR\Employee;
use App\Models\System\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\Routing\RoutingListStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property string $id
 * @property RoutingListStatus $status
 * @property string|null $assigned_driver
 * @property string|null $assigned_vehicle
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property string|null $created_by
 * @property-read Carbon $updated_at
 *
 * @property-read Employee|null $driver
 * @property-read Vehicle|null $vehicle
 * @property-read Employee|null $creator
 * @property-read Collection<int, RoutingListStop> $stops
 */
class RoutingList extends Model
{
    use HasUuids;

    protected $casts = [
        'status' => RoutingListStatus::class,
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_driver');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'assigned_vehicle');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function stops(): HasMany
    {
        return $this->hasMany(RoutingListStop::class, 'routing_list_id');
    }
}
