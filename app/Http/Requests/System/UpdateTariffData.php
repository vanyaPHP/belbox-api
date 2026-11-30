<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTariffData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['nullable', 'boolean'],
            'min_weight_grams' => ['nullable', 'integer'],
            'max_weight_grams' => ['nullable', 'gt:min_weight_grams'],
            'price_cops' => ['nullable', 'integer'],
            'delivery_type' => ['nullable', Rule::enum(DeliveryType::class)],
            'available_from' => ['nullable', 'date', 'date_format:Y-m-d'],
            'available_to' => ['nullable', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }
}
