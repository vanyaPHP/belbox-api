<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\System\VehicleStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'make' => ['nullable', 'string'],
            'model' => ['nullable', 'string'],
            'plate_number' => ['nullable', 'string'],
            'status' => ['nullable', Rule::enum(VehicleStatus::class)],
        ];
    }
}
