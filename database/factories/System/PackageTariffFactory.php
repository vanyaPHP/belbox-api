<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Models\System\PackageTariff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PackageTariff>
 */
class PackageTariffFactory extends Factory
{
    protected $model = PackageTariff::class;

    public function definition(): array
    {
        $availableFrom = fake()->dateTimeBetween('now', '+1 month');
        $availableTo = fake()->dateTimeBetween($availableFrom, '+3 month');

        return [
            'is_business' => fake()->boolean(),
            'name' => fake()->title(),
            'subtitle' => fake()->sentence(),
            'price_cops' => fake()->numberBetween(100, 1000),
            'available_from' => $availableFrom->format('Y-m-d'),
            'available_to' => $availableTo->format('Y-m-d'),
        ];
    }

    public function withBusinessFlag(bool $isBusiness): static
    {
        return $this->state(fn () => ['is_business' => $isBusiness]);
    }

    public function nonBusiness(): static
    {
        return $this->withBusinessFlag(false);
    }

    public function business(): static
    {
        return $this->withBusinessFlag(true);
    }
}
