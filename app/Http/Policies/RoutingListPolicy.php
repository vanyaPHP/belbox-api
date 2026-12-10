<?php

namespace App\Http\Policies;

use App\Enums\Identity\Role;
use App\Enums\Routing\RoutingListStatus;
use App\Models\Routing\RoutingList;

final readonly class RoutingListPolicy
{
    public static function canListAll(): bool
    {
        return auth()->user()->hasRole(Role::RoutingManager->value);
    }

    public static function canView(RoutingList $routingList): bool
    {
        return self::canListAll()
            || $routingList->assigned_driver == auth()->user()->employee->id;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole(Role::RoutingManager->value);
    }

    public static function canUpdate(RoutingList $routingList): bool
    {
        return auth()->user()->hasRole(Role::RoutingManager->value)
            && $routingList->status === RoutingListStatus::Created;
    }

    public static function canDelete(RoutingList $routingList): bool
    {
        return auth()->user()->hasRole(Role::RoutingManager->value)
            && $routingList->status === RoutingListStatus::Created;
    }
}
