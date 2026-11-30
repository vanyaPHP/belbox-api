<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePackageTariffData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['required', 'boolean'],
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => [
                'required',
                'string',
                'max:255',
                Rule::unique('package_tariffs', 'subtitle')
                    ->where('name', $this->input('name'))
                    ->where('is_business', $this->boolean('is_business')),
            ],
            'price_cops' => ['required', 'integer', 'min:0'],
            'available_from' => ['required', 'date', 'date_format:Y-m-d'],
            'available_to' => ['required', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }
}
