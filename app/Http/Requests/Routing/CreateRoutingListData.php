<?php

declare(strict_types=1);

namespace App\Http\Requests\Routing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateRoutingListData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'driver_id' => ['required', 'exists:employees,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'starts_at' => ['required', 'date', 'date_format:Y-m-d H:i:s', 'after_or_equal:now'],
            'ends_at' => ['required', 'date', 'date_format:Y-m-d H:i:s', 'after_or_equal:starts_at'],
            'stops' => ['required', 'array', 'min:2'],
            'stops.*.type' => ['required', 'string', Rule::in(['location', 'address'])],
            'stops.*.location_id' => [
                'nullable',
                'required_if:stops.*.type,location',
                'prohibited_if:stops.*.type,address',
                'exists:locations,id',
            ],
            'stops.*.address' => [
                'nullable',
                'string',
                'required_if:stops.*.type,address',
                'prohibited_if:stops.*.type,location',
            ],
            'stops.*.shipment_parcels' => ['nullable', 'array'],
            'stops.*.shipment_parcels.*' => ['required', 'distinct', 'exists:parcels,id'],
            'stops.*.acceptance_parcels' => ['nullable', 'array'],
            'stops.*.acceptance_parcels.*' => ['required', 'distinct', 'exists:parcels,id'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $stops = $this->input('stops', []);
                foreach ($stops as $index => $stop) {
                    $type = $stop['type'] ?? null;
                    $shipment = $stop['shipment_parcels'] ?? [];
                    $acceptance = $stop['acceptance_parcels'] ?? [];

                    if ($index === 0) {
                        if ($type !== 'location') {
                            $validator->errors()->add(
                                "stops.{$index}.type",
                                'The first stop must be a location.',
                            );
                        }

                        if (! empty($acceptance)) {
                            $validator->errors()->add(
                                "stops.{$index}.acceptance_parcels",
                                'The first stop cannot have acceptance parcels.',
                            );
                        }

                        if (empty($shipment)) {
                            $validator->errors()->add(
                                "stops.{$index}.shipment_parcels",
                                'The first stop must have at least one shipment parcel.',
                            );
                        }

                        continue;
                    }

                    if ($type === 'address') {
                        if (! empty($shipment)) {
                            $validator->errors()->add(
                                "stops.{$index}.shipment_parcels",
                                'Address stop cannot have shipment parcels.',
                            );
                        }

                        if (empty($acceptance)) {
                            $validator->errors()->add(
                                "stops.{$index}.acceptance_parcels",
                                'Address stop must have at least one acceptance parcel.',
                            );
                        }
                    } else {
                        if (empty($shipment) && empty($acceptance)) {
                            $validator->errors()->add(
                                "stops.{$index}",
                                'Location stop must contain either shipment or acceptance parcels.',
                            );
                        }
                    }
                }
            },
        ];
    }
}
