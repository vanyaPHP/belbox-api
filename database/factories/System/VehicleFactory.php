<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Enums\System\VehicleStatus;
use App\Models\System\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'status' => VehicleStatus::Active,
            'make' => fake()->randomElement(['Ford', 'Mercedes-Benz', 'Renault', 'Volkswagen']),
            'model' => fake()->randomElement(['Transit', 'Sprinter', 'Kangoo', 'Crafter']),
            'plate_number' => fake()->unique()->regexify('[0-9]{4} [ABEIKMHOPCTX]{2}-[1-7]'),
        ];
    }

    public function withStatus(VehicleStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function draft(): static
    {
        return $this->withStatus(VehicleStatus::Draft);
    }

    public function maintenance(): static
    {
        return $this->withStatus(VehicleStatus::Maintenance);
    }

    public function inactive(): static
    {
        return $this->withStatus(VehicleStatus::Inactive);
    }
}
