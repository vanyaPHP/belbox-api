<?php

namespace App\Models\Routing;

use App\Enums\Routing\RoutingListStopItemAction;

use App\Models\System\Location;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Collection;


/**
 * @property string $id
 * @property string $routing_list_id
 * @property int $order
 * @property bool $is_completed
 * @property string|null $location_id
 * @property string|null $delivery_address
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 *
 * @property-read RoutingList $routingList
 * @property-read Location|null $location
 * @property-read Collection<int, RoutingListStopItem> $items
 * @property-read Collection<int, RoutingListStopItem> $shipmentItems
 * @property-read Collection<int, RoutingListStopItem> $acceptanceItems
 */
class RoutingListStop extends Model
{
    use HasUuids;

    protected $casts = [
        'is_completed' => 'bool',
    ];

    public function routingList(): BelongsTo
    {
        return $this->belongsTo(RoutingList::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RoutingListStopItem::class, 'routing_list_stop_id');
    }

    public function shipmentItems(): HasMany
    {
        return $this->hasMany(RoutingListStopItem::class, 'routing_list_stop_id')
            ->where('action', RoutingListStopItemAction::Shipment);
    }

    public function acceptanceItems(): HasMany
    {
        return $this->hasMany(RoutingListStopItem::class, 'routing_list_stop_id')
            ->where('action', RoutingListStopItemAction::Acceptance);
    }
}
