<?php

declare(strict_types=1);

namespace App\Services\Pricing\DTO;

use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Http\Requests\CalculatePriceRequest;
use App\Models\BusinessCustomer;
use App\Models\Parcel;
use App\Models\System\AdditionalCharge;
use App\Models\System\Tariff;
use Illuminate\Database\Eloquent\Builder;

final readonly class CalculateParcelPriceDTO
{
    /**
     * @param AdditionalChargeDTO[] $additionalCharges
     */
    public function __construct(
        public Tariff $basicTariff,
        public array $additionalCharges,
    ) {}

    public static function fromRequest(CalculatePriceRequest $request): CalculateParcelPriceDTO|string
    {
        $isBusiness = $request->boolean('is_business');
        $deliveryType = DeliveryType::from($request->input('delivery_type'));
        $services = $request->input('services', []);
        $additionalCharges = [];

        $basicTariff = self::getBasicTariff(
            $isBusiness,
            $request->integer('weight_grams'),
            $deliveryType,
        );
        if (!$basicTariff) {
            return "No basic tariff found for requested parameters";
        }

        foreach ($services as $service) {
            $additionalCharge = self::getAdditionalCharge(
                $isBusiness,
                ServiceType::from($service['type']),
                $deliveryType,
            );
            if (!$additionalCharge) {
                return "No additional charge tariff found for requested service: " . $service['type'];
            }

            $service['metadata'] = array_key_exists('metadata', $service) ? $service['metadata'] : [];
            $additionalCharges []= new AdditionalChargeDTO(
                $additionalCharge,
                $service,
            );
        }

        return new self(
            $basicTariff,
            $additionalCharges,
        );
    }

    public static function fromParcel(Parcel $parcel): CalculateParcelPriceDTO|string
    {
        $isBusiness = $parcel->sender->businessCustomer instanceof BusinessCustomer;
        $deliveryType = $parcel->delivery_type;
        $services = $parcel->services;
        $additionalCharges = [];

        $basicTariff = self::getBasicTariff(
            $isBusiness,
            $parcel->weight_grams,
            $deliveryType,
        );
        if (!$basicTariff) {
            return "No basic tariff found for requested parameters";
        }

        foreach ($services as $service) {
            $additionalCharge = self::getAdditionalCharge(
                $isBusiness,
                ServiceType::from($service['type']),
                $deliveryType,
            );
            if (!$additionalCharge) {
                return "No additional charge tariff found for requested service: " . $service['type'];
            }

            $service['metadata'] = array_key_exists('metadata', $service) ? $service['metadata'] : [];
            $additionalCharges []= new AdditionalChargeDTO(
                $additionalCharge,
                $service,
            );
        }

        return new self(
            $basicTariff,
            $additionalCharges,
        );
    }

    private static function getBasicTariff(
        bool $isBusiness,
        int $weightGrams,
        DeliveryType $deliveryType
    ): ?Tariff {
        $current = now();

        return Tariff::query()
            ->where('is_business', $isBusiness)
            ->where('delivery_type', $deliveryType)
            ->where('min_weight_grams', '<=', $weightGrams)
            ->where('max_weight_grams', '>=', $weightGrams)
            ->whereDate('available_from', '<=', $current)
            ->whereDate('available_to', '>=', $current)
            ->first();
    }

    private static function getAdditionalCharge(
        bool $isBusiness,
        ServiceType $serviceType,
        DeliveryType $deliveryType,
    ): ?AdditionalCharge {
        $current = now();

        return AdditionalCharge::query()
            ->where('is_business', $isBusiness)
            ->where('service_type', $serviceType)
            ->whereDate('available_from', '<=', $current)
            ->whereDate('available_to', '>=', $current)
            ->where(function (Builder $query) use ($deliveryType) {
                $query->where('delivery_type', $deliveryType)
                    ->orWhereNull('delivery_type');
            })
            ->orderByRaw('CASE WHEN delivery_type = ? THEN 1 ELSE 2 END', [$deliveryType->value])
            ->first();
    }
}
