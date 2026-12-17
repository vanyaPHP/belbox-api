<?php

declare(strict_types=1);

namespace App\Services\Pricing;

use App\Enums\CalculationType;
use App\Models\System\Tariff;
use App\Services\Pricing\Calculators\CalculatorInterface;
use App\Services\Pricing\Calculators\FixedPriceCalculator;
use App\Services\Pricing\Calculators\PercentageFromBaseTariffCalculator;
use App\Services\Pricing\Calculators\PercentageFromValueCalculator;
use App\Services\Pricing\DTO\AdditionalChargeDTO;
use App\Services\Pricing\DTO\CalculateParcelPriceDTO;

final readonly class ParcelPriceCalculationService
{
    /**
     * @return array{
     *      basic_tariff_price_cops: int,
     *      services: array<int, array{
     *          array{
     *              service: string,
     *              price_cops: int,
     *          }
     *      }>,
     *      total_price: int,
     * }
     */
    public function calculate(CalculateParcelPriceDTO $parcelPriceDTO): array
    {
        $fullTariffCalculationDTOs = [];
        /**
         * @var $additionalChargeCalculationResults array{
         *     array{
         *         service: string,
         *         price_cops: integer,
         *     }
         * }
         */
        $additionalChargeCalculationResults = [];

        foreach ($parcelPriceDTO->additionalCharges as $additionalChargeCalculationDto) {
            $calculationType = $additionalChargeCalculationDto->additionalCharge->calculation_type;
            if ($calculationType === CalculationType::PercentageFromFullTariff) {
                $fullTariffCalculationDTOs []= $additionalChargeCalculationDto;
            } else {
                $additionalChargeCalculationResults []= $this->calculateAdditionalCharge(
                    $this->resolveCalculator($calculationType),
                    $additionalChargeCalculationDto,
                    $parcelPriceDTO->basicTariff,
                );
            }
        }

        if (count($fullTariffCalculationDTOs) > 0) {
            $tempFullTariffObject = clone $parcelPriceDTO->basicTariff;
            $tempFullTariffObject->price_cops = $parcelPriceDTO->basicTariff->price_cops
                + array_sum(array_column($additionalChargeCalculationResults, 'price_cops'));

            $calculator = new PercentageFromBaseTariffCalculator();
            foreach ($fullTariffCalculationDTOs as $fullTariffCalculationDTO) {
                $additionalChargeCalculationResults []= $this->calculateAdditionalCharge(
                    $calculator,
                    $fullTariffCalculationDTO,
                    $tempFullTariffObject,
                );
            }
        }

        return [
            'basic_tariff_price_cops' => $parcelPriceDTO->basicTariff->price_cops,
            'services' => $additionalChargeCalculationResults,
            'total_price' => $parcelPriceDTO->basicTariff->price_cops
                +  array_sum(array_column($additionalChargeCalculationResults, 'price_cops')),
        ];
    }

    public function resolveCalculator(CalculationType $calculationType): CalculatorInterface
    {
        return match ($calculationType) {
            CalculationType::Fixed => new FixedPriceCalculator(),
            CalculationType::PercentageFromCashOnDeliveryValue,
            CalculationType::PercentageFromDeclaredValue => new PercentageFromValueCalculator(),
            CalculationType::PercentageFromBaseTariff,
            CalculationType::PercentageFromFullTariff => new PercentageFromBaseTariffCalculator(),
        };
    }

    /**
     * @return array{
     *     service: string,
     *     price_cops: int,
     * }
     */
    private function calculateAdditionalCharge(
        CalculatorInterface $calculator,
        AdditionalChargeDTO $additionalChargeDTO,
        Tariff $tariff,
    ): array {
        $additionalChargeCalculationResult = $calculator->calculate($additionalChargeDTO, $tariff);

        return $additionalChargeCalculationResult->toArray();
    }
}
