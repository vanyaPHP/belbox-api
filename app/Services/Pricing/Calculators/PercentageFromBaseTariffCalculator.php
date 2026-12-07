<?php

namespace App\Services\Pricing\Calculators;

use App\Enums\ServiceType;
use App\Models\System\Tariff;
use App\Services\Pricing\DTO\AdditionalChargeCalculationResult;
use App\Services\Pricing\DTO\AdditionalChargeDTO;

final readonly class PercentageFromBaseTariffCalculator implements CalculatorInterface
{
    public function calculate(
        AdditionalChargeDTO $additionalChargeDto,
        Tariff $baseTariff = null,
    ): AdditionalChargeCalculationResult {
        $baseTariffPriceCops = $baseTariff->price_cops;
        $serviceMultiplier = $additionalChargeDto->additionalCharge->percentage_value / 10 / 100;
        $servicePriceCops = $baseTariffPriceCops * $serviceMultiplier;

        return new AdditionalChargeCalculationResult(
            (int) $servicePriceCops,
            ServiceType::from($additionalChargeDto->service['type']),
        );
    }
}
