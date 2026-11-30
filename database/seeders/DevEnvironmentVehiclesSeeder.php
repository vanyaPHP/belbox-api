<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\System\Vehicle;
use Illuminate\Database\Seeder;

class DevEnvironmentVehiclesSeeder extends Seeder
{
    public function run(): void
    {
        Vehicle::factory()->count(15)->create();
        Vehicle::factory()->count(2)->draft()->create();
        Vehicle::factory()->count(2)->maintenance()->create();
        Vehicle::factory()->count(1)->inactive()->create();
    }
}
