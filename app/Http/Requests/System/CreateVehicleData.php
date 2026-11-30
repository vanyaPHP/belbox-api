<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class CreateVehicleData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'make' => ['required', 'string'],
            'model' => ['required', 'string'],
            'plate_number' => ['required', 'string', 'unique:vehicles,plate_number'],
        ];
    }
}
