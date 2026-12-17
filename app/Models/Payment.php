<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Enums\PaymentStatus;
use App\Enums\ServiceType;
use App\Enums\PayerType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $parcel_id
 * @property PaymentStatus $status
 * @property int $amount_cops
 * @property ServiceType $service_type
 * @property PayerType $payer_type
 * @property-read Carbon $created_at
 * @property-read Carbon $created_at
 *
 * @property-read Parcel $parcel
 */
class Payment extends Model
{
    use HasUuids;

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class);
    }
}
