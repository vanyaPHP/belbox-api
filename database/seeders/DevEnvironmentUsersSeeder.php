<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use App\Models\System\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class DevEnvironmentUsersSeeder extends Seeder
{
    public function run(): void
    {
        $startDate = now()->subYear()->format('Y-m-d');

        User::factory()
            ->state([
                'full_name' => 'Super Admin',
                'email' => 'super_admin@belbox.by',
                'password' => 'password',
            ])
            ->superAdmin([
                'start_date' => $startDate,
                'personal_email' => 'personal_super_admin@gmail.com',
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'System Admin',
                'email' => 'system_admin@belbox.by',
                'password' => 'password',
            ])
            ->systemAdmin([
                'start_date' => $startDate,
                'personal_email' => 'personal_system_admin@gmail.com',
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Routing Manager',
                'email' => 'routing_manager@belbox.by',
                'password' => 'password',
            ])
            ->routingManager([
                'start_date' => $startDate,
                'personal_email' => 'personal_routing_manager@gmail.com',
            ])
            ->create();

        $hrHead = User::factory()
            ->state([
                'full_name' => 'HR Head',
                'email' => 'hr_head@belbox.by',
                'password' => 'password',
            ])
            ->hrHead([
                'start_date' => $startDate,
                'personal_email' => 'personal_hr_head@gmail.com',
            ])
            ->create();

        $hrManager = User::factory()
            ->state([
                'full_name' => 'HR Manager',
                'email' => 'hr_manager@belbox.by',
                'password' => 'password',
            ])
            ->hrManager([
                'head_id' => $hrHead->employee->id,
                'manager_id' => $hrHead->employee->id,
                'start_date' => $startDate,
                'personal_email' => 'personal_hr_manager@gmail.com',
            ])
            ->create();

        $driverUpline = User::factory()
            ->state([
                'full_name' => 'Driver Upline',
                'email' => 'driver_upline@belbox.by',
                'password' => 'password',
            ])
            ->driver([
                'manager_id' => $hrManager->employee->id,
                'start_date' => $startDate,
                'personal_email' => 'personal_driver_upline@gmail.com',
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Driver Downline',
                'email' => 'driver_downline@belbox.by',
                'password' => 'password',
            ])
            ->driver([
                'head_id' => $driverUpline->employee->id,
                'manager_id' => $hrManager->employee->id,
                'start_date' => $startDate,
                'personal_email' => 'personal_driver_downline@gmail.com',
            ])
            ->create();

        $activePostalPoints = Location::query()
            ->where('status', LocationStatus::Active)
            ->where('type', LocationType::PostalPoint)
            ->get();

        $uplinePostalPointManager = User::factory()
            ->state([
                'full_name' => 'PP ManagerUpline',
                'email' => 'postal_point_manager_upline@belbox.by',
                'password' => 'password',
            ])
            ->postalPointManager([
                'manager_id' => $hrManager->employee->id,
                'metadata' => [
                    'location_id' => $activePostalPoints->first()?->id,
                ],
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'PP ManagerDownline',
                'email' => 'postal_point_manager_downline@belbox.by',
                'password' => 'password',
            ])
            ->postalPointManager([
                'head_id' => $uplinePostalPointManager->employee->id,
                'manager_id' => $hrManager->employee->id,
                'metadata' => [
                    'location_id' => $activePostalPoints->skip(1)->first()?->id,
                ],
            ]);

        $activeWarehouses = Location::query()
            ->where('status', LocationStatus::Active)
            ->where('type', LocationType::Warehouse)
            ->get();

        $uplineWarehouseManager = User::factory()
            ->state([
                'full_name' => 'Warehouse ManagerUpline',
                'email' => 'warehouse_manager_upline@belbox.by',
                'password' => 'password',
            ])
            ->warehouseManager([
                'manager_id' => $hrManager->employee->id,
                'metadata' => [
                    'location_id' => $activeWarehouses->first()?->id,
                ],
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Warehouse ManagerDownline',
                'email' => 'warehouse_manager_downline@belbox.by',
                'password' => 'password',
            ])
            ->warehouseManager([
                'head_id' => $uplineWarehouseManager->employee->id,
                'manager_id' => $hrManager->employee->id,
                'metadata' => [
                    'location_id' => $activeWarehouses->skip(1)->first()?->id,
                ],
            ]);

        User::factory()
            ->state([
                'full_name' => 'Default Customer',
                'email' => 'default_customer@gmail.com',
                'password' => 'password',
            ])
            ->customer([
                'phone_number' => '+375447772220'
            ])
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Business Customer',
                'email' => 'business_customer@gmail.com',
                'password' => 'password',
            ])
            ->businessCustomer([
                'contact_phone_number' => '+375447777770'
            ])
            ->create();
    }
}
