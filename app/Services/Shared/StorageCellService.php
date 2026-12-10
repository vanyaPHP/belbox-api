<?php

declare(strict_types=1);

namespace App\Services\Shared;

use App\Models\System\StorageCell;

final readonly class StorageCellService
{
    public function clear(string $cellId): void
    {
        StorageCell::query()->find($cellId)?->update([
            'is_active' => true,
        ]);
    }

    public function occupy(string $cellId): void
    {
        StorageCell::query()->find($cellId)?->update([
            'is_active' => false,
        ]);
    }
}
