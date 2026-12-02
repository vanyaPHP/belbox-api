<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use Database\Factories\System\LocationFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * @property string $id
 * @property LocationStatus $status
 * @property LocationType $type
 * @property int $number
 * @property string $city
 * @property string $street
 * @property int $house_number
 * @property int|null $housing_number
 * @property array $metadata
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 *
 * @property-read Collection<int, StorageCell> $storageCells
 */
class Location extends Model
{
    /** @use HasFactory<LocationFactory> */
    use HasUuids, HasFactory;

    protected $casts = [
        'status' => LocationStatus::class,
        'type' => LocationType::class,
        'metadata' => 'array',
    ];

    public function storageCells(): HasMany
    {
        return $this->hasMany(StorageCell::class, 'location_id');
    }
}
