<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use App\Models\System\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        return [
            'status' => LocationStatus::Active,
            'type' => LocationType::PostalPoint,
            'number' => fake()->unique()->numberBetween(1, 10000),
            'city' => fake()->city(),
            'street' => fake()->streetName(),
            'house_number' => fake()->buildingNumber(),
            'housing_number' => fake()->numberBetween(1, 20),
            'metadata' => [
                'max_capacity' => 100,
                'max_weight' => 30,
            ],
        ];
    }

    public function withStatus(LocationStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function draft(): static
    {
        return $this->withStatus(LocationStatus::Draft);
    }

    public function temporaryClosed(): static
    {
        return $this->withStatus(LocationStatus::TemporaryClosed);
    }

    public function closed(): static
    {
        return $this->withStatus(LocationStatus::Closed);
    }

    public function withType(LocationType $type): static
    {
        return $this->state(fn () => ['type' => $type]);
    }

    public function warehouse(): static
    {
        return $this->withType(LocationType::Warehouse);
    }
}
