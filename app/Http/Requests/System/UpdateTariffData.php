<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\DeliveryType;
use App\Http\Requests\Concerns\ChecksPeriodOverlap;
use App\Models\System\Tariff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTariffData extends FormRequest
{
    use ChecksPeriodOverlap;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tariff = $this->tariff();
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

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $tariff = $this->tariff();
                if (! $tariff) {
                    return;
                }

                $this->failIfPeriodOverlaps(
                    $validator,
                    Tariff::query()
                        ->whereKeyNot($tariff->id)
                        ->where('is_business', $this->input('is_business') !== null ? $this->boolean('is_business') : $tariff->is_business)
                        ->where('delivery_type', $this->input('delivery_type') ?? $tariff->delivery_type->value)
                        ->where('min_weight_grams', '<=', $this->input('max_weight_grams') ?? $tariff->max_weight_grams)
                        ->where('max_weight_grams', '>=', $this->input('min_weight_grams') ?? $tariff->min_weight_grams),
                    $this->input('available_from') ?? $tariff->available_from->format('Y-m-d'),
                    $this->input('available_to') ?? $tariff->available_to->format('Y-m-d'),
                );
            },
        ];
    }

    private function tariff(): ?Tariff
    {
        return once(fn () => Tariff::query()->find($this->route('id')));
    }
}
