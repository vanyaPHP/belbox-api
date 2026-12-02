<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            DevEnvironmentLocationsSeeder::class,
            DevEnvironmentVehiclesSeeder::class,
            DevEnvironmentTariffsSeeder::class,
            DevEnvironmentAdditionalChargesSeeder::class,
            DevEnvironmentPackageTariffsSeeder::class,
            DevEnvironmentUsersSeeder::class,
        ]);
    }
}
