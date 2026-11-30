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
            'make' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'plate_number' => ['nullable', 'string', 'max:255', Rule::unique('vehicles', 'plate_number')->ignore($this->route('id'))],
            'status' => ['nullable', Rule::enum(VehicleStatus::class)],
        ];
    }
}
