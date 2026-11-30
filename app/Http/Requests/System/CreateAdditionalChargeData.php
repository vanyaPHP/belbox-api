<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateAdditionalChargeData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['required', 'boolean'],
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
}
