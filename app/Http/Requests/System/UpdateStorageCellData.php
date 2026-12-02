<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Enums\System\StorageCellType;
use App\Models\System\StorageCell;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStorageCellData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locationId = $this->route('id');
        $cellType = StorageCellType::tryFrom($this->input('type', ''))
            ?? StorageCell::query()->find($this->route('storageCellId'))->type->value;

        return [
            'code' => [
                'sometimes',
                'string',
                Rule::unique('storage_cells', 'code')
                    ->where(fn ($query) => $query->where('location_id', $locationId))
                    ->ignore($this->route('storageCellId'))
            ],
            'type' => ['sometimes', Rule::enum(StorageCellType::class)],
            'max_parcels' => [
                'sometimes',
                'integer',
                Rule::requiredIf(fn () => $this->input('type')),
                Rule::when(
                    $cellType === StorageCellType::Cell->value,
                    ['size:1']
                )
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
