<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ParcelStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $parcel_id
 * @property ParcelStatus|null $old_status
 * @property ParcelStatus $new_status
 * @property string|null $description
 * @property string|null $changed_by
 * @property-read Carbon $created_at
 *
 * @property-read Parcel $parcel
 * @property-read User|null $changedBy
 */
class ParcelStatusHistory extends Model
{
    use HasUuids;

    protected $table = 'parcel_status_history';
    const UPDATED_AT = null;

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class, 'parcel_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
