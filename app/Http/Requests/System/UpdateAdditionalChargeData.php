<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Http\Requests\Concerns\ChecksPeriodOverlap;
use App\Models\System\AdditionalCharge;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateAdditionalChargeData extends FormRequest
{
    use ChecksPeriodOverlap;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $charge = $this->charge();
        $calculationType = $this->input('calculation_type') ?? $charge?->calculation_type?->value;
        $isFixed = $calculationType === CalculationType::Fixed->value;
        $typeChanged = $this->filled('calculation_type') && $this->input('calculation_type') !== $charge?->calculation_type?->value;
        $availableFrom = $this->input('available_from') ?? $charge?->available_from?->format('Y-m-d');
        $availableTo = $this->input('available_to') ?? $charge?->available_to?->format('Y-m-d');

        return [
            'is_business' => ['sometimes', 'boolean'],
            'service_type' => ['sometimes', Rule::enum(ServiceType::class)],
            'name' => ['sometimes', 'string', 'max:255'],
            'calculation_type' => ['sometimes', Rule::enum(CalculationType::class)],
            'delivery_type' => ['sometimes', 'nullable', Rule::enum(DeliveryType::class)],
            'percentage_value' => [
                Rule::requiredIf(! $isFixed && ($typeChanged || $this->has('percentage_value'))),
                Rule::prohibitedIf($isFixed),
                'nullable',
                'integer',
                'min:0',
                'max:1000',
            ],
            'price_cops' => [
                Rule::requiredIf($isFixed && ($typeChanged || $this->has('price_cops'))),
                Rule::prohibitedIf(! $isFixed),
                'nullable',
                'integer',
                'min:0',
            ],
            'available_from' => ['sometimes', 'date', 'date_format:Y-m-d', ...($availableTo ? ["before:$availableTo"] : [])],
            'available_to' => ['sometimes', 'date', 'date_format:Y-m-d', ...($availableFrom ? ["after:$availableFrom"] : [])],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $charge = $this->charge();
                if (! $charge) {
                    return;
                }

                $this->failIfPeriodOverlaps(
                    $validator,
                    AdditionalCharge::query()
                        ->whereKeyNot($charge->id)
                        ->where('is_business', $this->has('is_business') ? $this->boolean('is_business') : $charge->is_business)
                        ->where('name', $this->input('name') ?? $charge->name)
                        ->where('service_type',
                            $this->has('service_type') ? ServiceType::from($this->input('service_type')) : $charge->service_type
                        )
                        ->competingForDeliveryType(
                            $this->has('delivery_type') ? $this->input('delivery_type') : $charge->delivery_type?->value,
                        ),
                    $this->input('available_from') ?? $charge->available_from->format('Y-m-d'),
                    $this->input('available_to') ?? $charge->available_to->format('Y-m-d'),
                );
            },
        ];
    }

    private function charge(): ?AdditionalCharge
    {
        return once(fn () => AdditionalCharge::query()->find($this->route('id')));
    }

    public function validated($key = null, $default = null): mixed
    {
        $data =  parent::validated($key, $default);

        if (is_array($data) && isset($data['calculation_type'])) {
            if ($data['calculation_type'] === CalculationType::Fixed->value) {
                $data['percentage_value'] = null;
            } else {
                $data['price_cops'] = null;
            }
        }

        return $data;
    }
}
