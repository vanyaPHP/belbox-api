<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\System\StorageCellType;
use Database\Factories\System\StorageCellFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $location_id
 * @property string $code
 * @property StorageCellType $type
 * @property int $max_parcels
 * @property bool $is_active // when set to true means no parcel is assigned 
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 *
 * @property-read Location $location
 */
class StorageCell extends Model
{
    /** @use HasFactory<StorageCellFactory> */
    use HasUuids, HasFactory;

    protected $casts = [
        'type' => StorageCellType::class,
        'is_active' => 'bool',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
