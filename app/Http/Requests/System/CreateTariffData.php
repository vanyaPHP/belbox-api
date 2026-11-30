<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\DeliveryType;
use App\Http\Requests\Concerns\ChecksPeriodOverlap;
use App\Models\System\Tariff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateTariffData extends FormRequest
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
            'min_weight_grams' => ['required', 'integer', 'min:0'],
            'max_weight_grams' => ['required', 'integer', 'gt:min_weight_grams'],
            'price_cops' => ['required', 'integer', 'min:0'],
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'available_from' => ['required', 'date', 'date_format:Y-m-d'],
            'available_to' => ['required', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->failIfPeriodOverlaps(
                $validator,
                Tariff::query()
                    ->where('is_business', $this->boolean('is_business'))
                    ->where('delivery_type', $this->input('delivery_type'))
                    ->where('min_weight_grams', '<=', $this->integer('max_weight_grams'))
                    ->where('max_weight_grams', '>=', $this->integer('min_weight_grams')),
                $this->input('available_from'),
                $this->input('available_to'),
            ),
        ];
    }
}
