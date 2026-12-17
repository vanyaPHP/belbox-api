<?php

declare(strict_types=1);

namespace App\Enums\Identity;

use App\Models\User;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case SystemAdmin = 'system_admin';
    case RoutingManager = 'routing_manager';
    case HrHead = 'hr_head';
    case HrManager = 'hr_manager';
    case PostalPointManager = 'postal_point_manager';
    case WarehouseManager = 'warehouse_manager';
    case Driver = 'driver';
    case BusinessCustomer = 'business_customer';
    case Customer = 'customer';

    /**
     * @return array<Role>
     */
    public static function assignableBy(?User $user): array
    {
        $excluded = [self::BusinessCustomer, self::Customer];
        if (! $user?->hasRole(self::SuperAdmin->value)) {
            $excluded[] = self::SuperAdmin;
        }

        return array_values(array_filter(
            self::cases(),
            fn (self $role): bool => ! in_array($role, $excluded, true),
        ));
    }

    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin => array_map(
                fn (Permission $permission) => $permission->value,
                Permission::cases(),
            ),
            self::SystemAdmin => [
                Permission::ReadEmployees->value,
                Permission::ReadLocations->value,
                Permission::WriteLocations->value,
                Permission::ReadVehicles->value,
                Permission::WriteVehicles->value,
                Permission::ReadTariffs->value,
                Permission::WriteTariffs->value,
                Permission::ReadAdditionalCharges->value,
                Permission::WriteAdditionalCharges->value,
                Permission::ReadPackageTariffs->value,
                Permission::WritePackageTariffs->value,
                Permission::ReadStorageCells->value,
                Permission::WriteStorageCells->value,
            ],
            self::RoutingManager => [
                Permission::ReadParcelApplications->value,
                Permission::WriteParcelApplications->value,
                Permission::ReadAvailability->value,
                Permission::ReadRoutingLists->value,
                Permission::WriteRoutingLists->value,
            ],
            self::HrHead => [
                Permission::ReadEmployees->value,
                Permission::WriteEmployees->value,
                Permission::ReadHirings->value,
                Permission::ApproveHirings->value,
                Permission::RejectHirings->value,
                Permission::ReadLocations->value,
                Permission::ReadVehicles->value,
            ],
            self::HrManager => [
                Permission::ReadEmployees->value,
                Permission::WriteEmployees->value,
                Permission::ReadLocations->value,
                Permission::ReadVehicles->value,
            ],
            self::Driver => [
                Permission::ReadEmployees->value,
            ],
            self::PostalPointManager => [
                Permission::ReadEmployees->value,
                Permission::ReadStorageCells->value,
                Permission::WriteStorageCells->value,
                Permission::ReadParcels->value,
                Permission::WriteParcels->value,
            ],
            self::WarehouseManager => [
                Permission::ReadEmployees->value,
                Permission::ReadStorageCells->value,
                Permission::WriteStorageCells->value,
            ],
            default => [],
        };
    }
}
