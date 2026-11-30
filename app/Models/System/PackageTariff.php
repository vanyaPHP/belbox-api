<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Models\Concerns\HasAvailabilityPeriod;
use Database\Factories\System\PackageTariffFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property bool $is_business
 * @property string $name
 * @property string $subtitle
 * @property int $price_cops
 * @property Carbon $available_from
 * @property Carbon $available_to
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 */
class PackageTariff extends Model
{
    /** @use HasFactory<PackageTariffFactory> */
    use HasUuids, HasFactory, HasAvailabilityPeriod;

    protected $casts = [
        'is_business' => 'bool',
        'available_from' => 'date',
        'available_to' => 'date',
    ];
}
