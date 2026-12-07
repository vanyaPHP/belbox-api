<?php

declare(strict_types=1);

namespace App\Services\Pricing\Calculators;

use App\Models\System\Tariff;
use App\Services\Pricing\DTO\AdditionalChargeCalculationResult;
use App\Services\Pricing\DTO\AdditionalChargeDTO;

interface CalculatorInterface
{
    public function calculate(
        AdditionalChargeDTO $additionalChargeDto,
        Tariff $baseTariff = null,
    ): AdditionalChargeCalculationResult;
}
