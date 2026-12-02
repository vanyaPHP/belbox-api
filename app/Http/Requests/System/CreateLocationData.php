<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\System\LocationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateLocationData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(LocationType::class)],
            'number' => ['required', 'integer', 'between:1,65535', 'unique:locations,number'],
            'city' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'house_number' => ['required', 'integer', 'between:1,65535'],
            'housing_number' => ['nullable', 'integer', 'between:1,255'],
            'metadata' => ['required', 'array'],
            'metadata.max_capacity' => ['required', 'integer', 'between:1,10000'],
            'metadata.max_weight' => ['required', 'integer', 'between:1,50'],
        ];
    }
}
