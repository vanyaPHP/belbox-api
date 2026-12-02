<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Enums\System\StorageCellType;
use App\Models\System\Location;
use App\Models\System\StorageCell;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorageCell>
 */
class StorageCellFactory extends Factory
{
    protected $model = StorageCell::class;

    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'code' => strtolower(fake()->unique()->bothify('?-###')),
            'type' => fake()->randomElement(StorageCellType::cases()),
            'max_parcels' => fake()->randomElement([1, 10, 50]),
            'is_active' => true,
        ];
    }
}
