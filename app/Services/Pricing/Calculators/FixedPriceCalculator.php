<?php

declare(strict_types=1);

namespace App\Services\Pricing\Calculators;

use App\Enums\ServiceType;
use App\Models\System\Tariff;
use App\Services\Pricing\DTO\AdditionalChargeCalculationResult;
use App\Services\Pricing\DTO\AdditionalChargeDTO;

final readonly class FixedPriceCalculator implements CalculatorInterface
{
    public function calculate(
        AdditionalChargeDTO $additionalChargeDto,
        Tariff $baseTariff = null,
    ): AdditionalChargeCalculationResult {
        return new AdditionalChargeCalculationResult(
            $additionalChargeDto->additionalCharge->price_cops,
            ServiceType::from($additionalChargeDto->service['type']),
        );
    }
}
