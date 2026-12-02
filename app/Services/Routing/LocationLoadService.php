<?php

declare(strict_types=1);

namespace App\Services\Routing;

use App\Enums\System\StorageCellType;
use App\Models\System\Location;
use App\Models\System\StorageCell;

final readonly class LocationLoadService
{
    public function getInfoForLocation(?Location $location): array
    {
        if (! $location) {
            return [];
        }

        $locationStorageCells = StorageCell::query()->where('location_id', $location->id)->get();
        $availableCells = $locationStorageCells
            ->where('type', StorageCellType::Cell)
            ->where('is_active', true)
            ->count();
        $availableShelves = $locationStorageCells
            ->where('type', StorageCellType::Shelf)
            ->where('is_active', true)
            ->count();
        $availableRacks = $locationStorageCells
            ->where('type', StorageCellType::Rack)
            ->where('is_active', true)
            ->count();
        $totalAvailableUnits = $availableCells + $availableShelves + $availableRacks;
        $unavailableUnits = $locationStorageCells->count() - $totalAvailableUnits;

        return [
            'available_cells' => $availableCells,
            'available_shelves' => $availableShelves,
            'available_racks' => $availableRacks,
            'total_available_units' => $totalAvailableUnits,
            'unavailable_units' => $unavailableUnits,
        ];
    }
}
