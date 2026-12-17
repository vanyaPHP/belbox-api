<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeliveryType;
use App\Enums\ParcelStatus;
use App\Enums\PayerType;
use App\Models\Routing\RoutingListStopItem;
use App\Models\System\Location;
use App\Models\System\StorageCell;
use App\Observers\ParcelObserver;
use App\Models\Concerns\InteractsWithPayments;
use Database\Factories\ParcelFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property string $id
 * @property string|null $original_id
 * @property ParcelStatus $status
 * @property string $tracking_number
 * @property string|null $sender_id
 * @property string $receiver_full_name
 * @property string $receiver_phone_number
 * @property string $receiver_email
 * @property int $weight_grams
 * @property int $length_sm
 * @property int $width_sm
 * @property int $height_sm
 * @property DeliveryType $delivery_type
 * @property string|null $start_location_id
 * @property string|null $current_location_id
 * @property string|null $finish_location_id
 * @property string|null $current_cell_id
 * @property string|null $city
 * @property string|null $street
 * @property string|null $house_number
 * @property string|null $housing_number
 * @property string|null $apartment_number
 * @property PayerType $shipment_payer
 * @property PayerType $cash_on_delivery_payer
 * @property array $services
 * @property Carbon|null $accepted_at
 * @property Carbon|null $issued_at
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 * @property-read Carbon|null $deleted_at
 *
 * @property-read Parcel|null $original
 * @property-read User|null $sender
 * @property-read Location|null $startLocation
 * @property-read Location|null $currentLocation
 * @property-read Location|null $finishLocation
 * @property-read StorageCell|null $currentSell
 * @property-read Collection<int, ParcelStatusHistory> $history
 * @property-read Collection<int, RoutingListStopItem> $routingListStopItems
 * @property-read Collection<int, Payment> $payments
 */
#[ObservedBy(ParcelObserver::class)]
class Parcel extends Model
{
    /** @use HasFactory<ParcelFactory> */
    use HasUuids, SoftDeletes, HasFactory, InteractsWithPayments;

    protected $casts = [
        'status' => ParcelStatus::class,
        'delivery_type' => DeliveryType::class,
        'shipment_payer' => PayerType::class,
        'cash_on_delivery_payer' => PayerType::class,
        'services' => 'array',
        'accepted_at' => 'date',
        'issued_at' => 'date',
    ];

    public function original(): BelongsTo
    {
        return $this->belongsTo(Parcel::class, 'original_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function startLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'start_location_id');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function finishLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'finish_location_id');
    }

    public function currentCell(): BelongsTo
    {
        return $this->belongsTo(StorageCell::class, 'current_cell_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(ParcelStatusHistory::class, 'parcel_id');
    }

    public function routingListStopItems(): HasMany
    {
        return $this->hasMany(RoutingListStopItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public static function generateTrackingNumber(string $prefix = 'BBX', int $randomLength = 10): string
    {
        do {
            $trackingNumber = sprintf(
                '%s-%s-%s',
                strtoupper($prefix),
                now()->format('ymd'),
                strtoupper(Str::random($randomLength)),
            );
        } while (static::where('tracking_number', $trackingNumber)->exists());

        return $trackingNumber;
    }
}
