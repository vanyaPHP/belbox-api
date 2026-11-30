<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Enums\DeliveryType;
use App\Models\Concerns\HasAvailabilityPeriod;
use Database\Factories\System\TariffFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property bool $is_business
 * @property int $min_weight_grams
 * @property int $max_weight_grams
 * @property int $price_cops
 * @property DeliveryType $delivery_type
 * @property Carbon $available_from
 * @property Carbon $available_to
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 */
class Tariff extends Model
{
    /** @use HasFactory<TariffFactory> */
    use HasUuids, HasFactory, HasAvailabilityPeriod;

    protected $casts = [
        'is_business' => 'bool',
        'delivery_type' => DeliveryType::class,
        'available_from' => 'date',
        'available_to' => 'date',
    ];
}
