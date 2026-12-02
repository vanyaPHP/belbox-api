<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\System\StorageCellType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateStorageCellData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locationId = $this->route('id');

        return [
            'code' => [
                'required',
                'string',
                Rule::unique('storage_cells', 'code')
                    ->where(fn ($query) => $query->where('location_id', $locationId))
            ],
            'type' => ['required', Rule::enum(StorageCellType::class)],
            'max_parcels' => [
                'required',
                'integer',
                Rule::when(
                    $this->input('type') === StorageCellType::Cell->value,
                    ['size:1']
                )
            ],
        ];
    }
}
