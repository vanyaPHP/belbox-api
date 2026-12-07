<?php

declare(strict_types=1);

namespace App\Services\Pricing\DTO;

use App\Enums\ServiceType;

final class AdditionalChargeCalculationResult
{
    public function __construct(
        public int $priceCops,
        public ServiceType $serviceType,
    ) {}

    public function toArray(): array
    {
        return [
            'price_cops' => $this->priceCops,
            'service' => $this->serviceType->value,
        ];
    }
}
