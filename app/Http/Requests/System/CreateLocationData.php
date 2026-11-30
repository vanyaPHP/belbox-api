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
            'number' => ['required', 'integer', 'unique:locations,number'],
            'city' => ['required', 'string'],
            'street' => ['required', 'string'],
            'house_number' => ['required', 'integer'],
            'housing_number' => ['nullable', 'integer'],
        ];
    }
}
