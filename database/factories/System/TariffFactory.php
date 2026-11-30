<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Enums\DeliveryType;
use App\Models\System\Tariff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Tariff>
 */
class TariffFactory extends Factory
{
    protected $model = Tariff::class;

    public function definition(): array
    {
        $availableFrom = Carbon::instance(fake()->dateTimeBetween('now', '+1 month'));

        return [
            'is_business' => fake()->boolean(),
            'min_weight_grams' => fake()->numberBetween(1000, 5000),
            'max_weight_grams' => fake()->numberBetween(5000, 10000),
            'price_cops' => fake()->numberBetween(100, 1500),
            'delivery_type' => fake()->randomElement(DeliveryType::cases()),
            'available_from' => $availableFrom->format('Y-m-d'),
            'available_to' => (clone $availableFrom)->addDays(rand(1, 30))->format('Y-m-d'),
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

    public function withDeliveryType(DeliveryType $deliveryType): static
    {
        return $this->state(fn () => ['delivery_type' => $deliveryType]);
    }

    public function pointPoint(): static
    {
        return $this->withDeliveryType(DeliveryType::PointPoint);
    }

    public function pointDoor(): static
    {
        return $this->withDeliveryType(DeliveryType::PointDoor);
    }
}
