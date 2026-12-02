<?php

declare(strict_types=1);

namespace Database\Factories\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Models\System\AdditionalCharge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdditionalCharge>
 */
class AdditionalChargeFactory extends Factory
{
    protected $model = AdditionalCharge::class;

    public function definition(): array
    {
        $availableFrom = fake()->dateTimeBetween('now', '+1 month');
        $availableTo = fake()->dateTimeBetween($availableFrom, '+3 month');
        $calculationType = fake()->randomElement(CalculationType::cases());

        return [
            'is_business' => fake()->boolean(),
            'service_type' => fake()->randomElement(ServiceType::cases()),
            'name' => fake()->domainWord(),
            'calculation_type' => $calculationType,
            'delivery_type' => fake()->randomElement(DeliveryType::cases()),
            'percentage_value' => $calculationType === CalculationType::Fixed
                ? null
                : fake()->numberBetween(10, 500),
            'price_cops' => $calculationType === CalculationType::Fixed
                ? fake()->numberBetween(100, 1000)
                : null,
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

    public function withCalculationType(CalculationType $calculationType): static
    {
        return $this->state(fn () => ['calculation_type' => $calculationType]);
    }

    public function percentageFromBaseTariff(): static
    {
        return $this->withCalculationType(CalculationType::PercentageFromBaseTariff);
    }

    public function percentageFromFullTariff(): static
    {
        return $this->withCalculationType(CalculationType::PercentageFromFullTariff);
    }

    public function percentageFromDeclaredValue(): static
    {
        return $this->withCalculationType(CalculationType::PercentageFromDeclaredValue);
    }

    public function percentageFromCashOnDeliveryValue(): static
    {
        return $this->withCalculationType(CalculationType::PercentageFromCashOnDeliveryValue);
    }

    public function fixed(): static
    {
        return $this->withCalculationType(CalculationType::Fixed);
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
