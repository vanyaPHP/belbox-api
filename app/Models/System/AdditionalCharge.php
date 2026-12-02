<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Models\Concerns\HasAvailabilityPeriod;
use Database\Factories\System\AdditionalChargeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property bool $is_business
 * @property ServiceType $service_type
 * @property string $name
 * @property CalculationType $calculation_type
 * @property DeliveryType|null $delivery_type
 * @property int|null $percentage_value
 * @property int|null $price_cops
 * @property Carbon $available_from
 * @property Carbon $available_to
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 */
class AdditionalCharge extends Model
{
    /** @use HasFactory<AdditionalChargeFactory> */
    use HasUuids, HasFactory, HasAvailabilityPeriod;

    protected $casts = [
        'is_business' => 'bool',
        'service_type' => ServiceType::class,
        'calculation_type' => CalculationType::class,
        'delivery_type' => DeliveryType::class,
        'available_from' => 'date',
        'available_to' => 'date',
    ];

    public function scopeCompetingForDeliveryType(Builder $query, ?string $deliveryType): Builder
    {
        if ($deliveryType === null || $deliveryType === '') {
            return $query;
        }

        return $query->where(fn (Builder $query) => $query
            ->where('delivery_type', $deliveryType)
            ->orWhereNull('delivery_type'));
    }
}
