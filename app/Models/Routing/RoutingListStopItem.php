<?php

namespace App\Models\Routing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Parcel;
use App\Enums\Routing\RoutingListStopItemAction;

/**
 * @property string $id
 * @property string $routing_list_stop_id
 * @property string $parcel_id
 * @property RoutingListStopItemAction $action
 * @property bool $is_shipped
 * @property bool $is_accepted
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 *
 * @property-read RoutingListStop $routingListStop
 * @property-read Parcel $parcel
 */
class RoutingListStopItem extends Model
{
    use HasUuids;

    protected $casts = [
        'action' => RoutingListStopItemAction::class,
        'is_shipped' => 'bool',
        'is_accepted' => 'bool',
    ];

    public function routingListStop(): BelongsTo
    {
        return $this->belongsTo(RoutingListStop::class);
    }

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class);
    }
}
