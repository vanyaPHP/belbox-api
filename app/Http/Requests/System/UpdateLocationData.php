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
            'number' => ['nullable', 'integer', 'between:1,65535', Rule::unique('locations', 'number')->ignore($this->route('id'))],
            'city' => ['nullable', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'house_number' => ['nullable', 'integer', 'between:1,65535'],
            'housing_number' => ['nullable', 'integer', 'between:1,255'],
            'metadata' => ['nullable', 'array'],
            'metadata.max_capacity' => ['nullable', 'integer', 'between:1,10000'],
            'metadata.max_weight' => ['nullable', 'integer', 'between:1,50'],
        ];
    }
}
