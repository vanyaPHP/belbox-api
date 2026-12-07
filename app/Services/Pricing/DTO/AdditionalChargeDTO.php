<?php

declare(strict_types=1);

namespace App\Services\Pricing\DTO;

use App\Models\System\AdditionalCharge;

final readonly class AdditionalChargeDTO
{
    /**
     * @param AdditionalCharge $additionalCharge
     * @param array $service{
     *     type: string,
     *     metadata: array,
     * }
     */
    public function __construct(
        public AdditionalCharge $additionalCharge,
        public array $service,
    ) {}
}
