<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\DeliveryType;
use App\Models\System\Tariff;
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
        $tariff = Tariff::query()->find($this->route('id'));
        $minWeight = $this->input('min_weight_grams') ?? $tariff?->min_weight_grams;
        $maxWeight = $this->input('max_weight_grams') ?? $tariff?->max_weight_grams;
        $availableFrom = $this->input('available_from') ?? $tariff?->available_from?->format('Y-m-d');
        $availableTo = $this->input('available_to') ?? $tariff?->available_to?->format('Y-m-d');

        return [
            'is_business' => ['nullable', 'boolean'],
            'min_weight_grams' => ['nullable', 'integer', 'min:0', ...(is_numeric($maxWeight) ? ["lt:$maxWeight"] : [])],
            'max_weight_grams' => ['nullable', 'integer', 'min:1', ...(is_numeric($minWeight) ? ["gt:$minWeight"] : [])],
            'price_cops' => ['nullable', 'integer', 'min:0'],
            'delivery_type' => ['nullable', Rule::enum(DeliveryType::class)],
            'available_from' => ['nullable', 'date', 'date_format:Y-m-d', ...($availableTo ? ["before:$availableTo"] : [])],
            'available_to' => ['nullable', 'date', 'date_format:Y-m-d', ...($availableFrom ? ["after:$availableFrom"] : [])],
        ];
    }
}
