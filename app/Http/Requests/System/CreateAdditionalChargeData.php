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

class CreateAdditionalChargeData extends FormRequest
{
    use ChecksPeriodOverlap;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['required', 'boolean'],
            'service_type' => ['required', Rule::enum(ServiceType::class)],
            'name' => ['required', 'string'],
            'calculation_type' => ['required', Rule::enum(CalculationType::class)],
            'delivery_type' => ['nullable', Rule::enum(DeliveryType::class)],
            'percentage_value' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000',
                Rule::prohibitedIf(fn () => $this->input('calculation_type') === CalculationType::Fixed->value),
                Rule::requiredIf(fn () => $this->input('calculation_type') !== CalculationType::Fixed->value),
            ],
            'price_cops' => [
                'nullable',
                'integer',
                'min:0',
                Rule::prohibitedIf(fn () => $this->input('calculation_type') !== CalculationType::Fixed->value),
                Rule::requiredIf(fn () => $this->input('calculation_type') === CalculationType::Fixed->value),
            ],
            'available_from' => ['required', 'date', 'date_format:Y-m-d'],
            'available_to' => ['required', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->failIfPeriodOverlaps(
                $validator,
                AdditionalCharge::query()
                    ->where('is_business', $this->boolean('is_business'))
                    ->where('name', $this->input('name'))
                    ->where('service_type', ServiceType::from($this->input('service_type')))
                    ->competingForDeliveryType($this->input('delivery_type')),
                $this->input('available_from'),
                $this->input('available_to'),
            ),
        ];
    }
}
