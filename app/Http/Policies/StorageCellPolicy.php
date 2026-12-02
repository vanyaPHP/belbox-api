<?php

namespace App\Http\Policies;

use App\Enums\Identity\Role;

final readonly class StorageCellPolicy
{
    public static function canViewForLocation(string $locationId): bool
    {
        $user = auth()->user();
        if ($user->hasRole(Role::SystemAdmin->value)) {
            return true;
        }

        return $user->hasRoles([Role::WarehouseManager->value, Role::PostalPointManager->value])
            && ($user->employee?->metadata['location_id'] ?? null) === $locationId;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole(Role::SystemAdmin->value);
    }

    public static function canUpdateForLocation(string $locationId, array $newData): bool
    {
        $user = auth()->user();
        if ($user->hasRole(Role::SystemAdmin->value)) {
            return true;
        }

        return $user->hasRoles([Role::WarehouseManager->value, Role::PostalPointManager->value])
            && ($user->employee?->metadata['location_id'] ?? null) === $locationId
            && count($newData) === 1
            && array_key_first($newData) === 'is_active';
    }
}
