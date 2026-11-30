<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLocationData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::enum(LocationStatus::class)],
            'type' => ['nullable', Rule::enum(LocationType::class)],
            'number' => ['nullable', 'integer', 'unique:locations,number'],
            'city' => ['nullable', 'string'],
            'street' => ['nullable', 'string'],
            'house_number' => ['nullable', 'integer'],
            'housing_number' => ['nullable', 'integer'],
        ];
    }
}
