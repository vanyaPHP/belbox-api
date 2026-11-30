<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePackageTariffData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string'],
            'subtitle' => ['nullable', 'string'],
            'price_cops' => ['nullable', 'integer'],
            'available_from' => ['nullable', 'date', 'date_format:Y-m-d'],
            'available_to' => ['nullable', 'date', 'date_format:Y-m-d', 'after:available_from'],
        ];
    }
}
