<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateTariffData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['required', 'boolean'],
            'min_weight_grams' => ['required', 'integer'],
            'max_weight_grams' => ['required', 'gt:min_weight_grams'],
            'price_cops' => ['required', 'integer'],
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'available_from' => ['required', 'date', 'date_format:Y-m-d'],
            'available_to' => ['required', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }
}
