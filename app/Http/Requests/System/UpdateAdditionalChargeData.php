<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdditionalChargeData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['sometimes', 'boolean'],
            'name' => ['sometimes', 'string'],
            'calculation_type' => ['sometimes', Rule::enum(CalculationType::class)],
            'delivery_type' => ['sometimes', 'nullable', Rule::enum(DeliveryType::class)],
            'percentage_value' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
                'max:1000',
                Rule::prohibitedIf(fn () => $this->input('calculation_type') === CalculationType::Fixed->value),
                Rule::requiredIf(fn () => $this->input('calculation_type') !== CalculationType::Fixed->value),
            ],
            'price_cops' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
                Rule::prohibitedIf(fn () => $this->input('calculation_type') !== CalculationType::Fixed->value),
                Rule::requiredIf(fn () => $this->input('calculation_type') === CalculationType::Fixed->value),
            ],
            'available_from' => ['sometimes', 'date', 'date_format:Y-m-d'],
            'available_to' => ['sometimes', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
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
