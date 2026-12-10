<?php

declare(strict_types=1);

namespace App\Http\Requests\Shared;

use App\Enums\Routing\RoutingListStopItemAction;
use App\Models\Routing\RoutingList;
use App\Models\Routing\RoutingListStop;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocationRoutingListProcessRequest extends FormRequest
{
    protected ?RoutingListStop $processedStop = null;

    public function authorize(): true
    {
        return true;
    }

    public function rules(): array
    {
        $locationId = auth()->user()->employee->metadata['location_id'];
        if (! $locationId) {
            return [];
        }

        /** @var Collection<int, RoutingListStop> $stops */
        $stops = RoutingList::query() ->find($this->route('id')) ?->stops()->get();
        $processedStop = $stops
            ->where('location_id', $locationId)
            ->where('is_completed', false)
            ->first();

        if (! $processedStop) {
            return [];
        }

        $this->processedStop = $processedStop;

        return [
            'shipment_items' => ['present', 'array'],
            'shipment_items.*' => [
                'required',
                'uuid',
                'distinct',
                Rule::exists('routing_list_stop_items', 'parcel_id')
                    ->where('routing_list_stop_id', $processedStop->id)
                    ->where('action', RoutingListStopItemAction::Shipment)
                    ->where('is_shipped', false),
            ],
            'acceptance_items' => ['present', 'array'],
            'acceptance_items.*.parcel_id' => [
                'required',
                'uuid',
                'distinct',
                Rule::exists('routing_list_stop_items', 'parcel_id')
                    ->where('routing_list_stop_id', $processedStop->id)
                    ->where('action', RoutingListStopItemAction::Acceptance)
                    ->where('is_accepted', false),
            ],
            'acceptance_items.*.cell_id' => [
                'required',
                'string',
                'distinct',
                Rule::exists('storage_cells', 'id')
                    ->where('location_id', $locationId)
                    ->where('is_active', true),
            ],
        ];
    }

    public function getProcessedStop(): ?RoutingListStop
    {
        return $this->processedStop;
    }
}
