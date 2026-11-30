<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Http\Requests\Concerns\ChecksPeriodOverlap;
use App\Models\System\PackageTariff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CreatePackageTariffData extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:255'],
            'price_cops' => ['required', 'integer', 'min:0'],
            'available_from' => ['required', 'date', 'date_format:Y-m-d'],
            'available_to' => ['required', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->failIfPeriodOverlaps(
                $validator,
                PackageTariff::query()
                    ->where('is_business', $this->boolean('is_business'))
                    ->where('name', $this->input('name'))
                    ->where('subtitle', $this->input('subtitle')),
                $this->input('available_from'),
                $this->input('available_to'),
            ),
        ];
    }
}
