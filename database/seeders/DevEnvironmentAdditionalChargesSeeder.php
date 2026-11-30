<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Models\System\AdditionalCharge;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DevEnvironmentAdditionalChargesSeeder extends Seeder
{
    private string $availableFrom;
    private string $availableTo;

    public function __construct()
    {
        $this->availableFrom = Carbon::now()->startOfYear()->format('Y-m-d');
        $this->availableTo = Carbon::now()->endOfYear()->format('Y-m-d');
    }

    public function run(): void
    {
        $this->createNonBusinessCharges();
        $this->createBusinessCharges();
    }

    public function createNonBusinessCharges(): void
    {
        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'За объявленную ценность посылки',
                'calculation_type' => CalculationType::PercentageFromDeclaredValue,
                'delivery_type' => null,
                'percentage_value' => 15,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'За пересылку посылки с отметкой «Хрупкое»',
                'calculation_type' => CalculationType::PercentageFromBaseTariff,
                'delivery_type' => null,
                'percentage_value' => 1000,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->pointPoint()
            ->state([
                'name' => 'За пересылку громоздкой посылки',
                'calculation_type' => CalculationType::Fixed,
                'percentage_value' => null,
                'price_cops' => 240,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        AdditionalCharge::factory()
            ->nonBusiness()
            ->pointDoor()
            ->state([
                'name' => 'За пересылку громоздкой посылки',
                'calculation_type' => CalculationType::Fixed,
                'percentage_value' => null,
                'price_cops' => 480,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'За пересылку посылки с описью вложения',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 180,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'Проверка комплектности при выдаче посылки',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 150,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'Пересылка почтового денежного перевода наложенного платежа',
                'calculation_type' => CalculationType::PercentageFromCashOnDeliveryValue,
                'delivery_type' => null,
                'percentage_value' => 15,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'Хранение регистрируемого почтового отправления (в т.ч. поступившего на возврат отправителю) свыше 7 календарных дней',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 48,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
    }

    public function createBusinessCharges(): void
    {
        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'За объявленную ценность посылки',
                'calculation_type' => CalculationType::PercentageFromDeclaredValue,
                'delivery_type' => null,
                'percentage_value' => 15,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'За пересылку посылки с отметкой «Хрупкое»',
                'calculation_type' => CalculationType::PercentageFromBaseTariff,
                'delivery_type' => null,
                'percentage_value' => 1000,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'За пересылку посылки с отметкой «Опись»',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 150,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'Проверка комплектности при выдаче посылки',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 130,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'Примерка вложения при выдаче посылки',
                'calculation_type' => CalculationType::PercentageFromDeclaredValue,
                'delivery_type' => null,
                'percentage_value' => 5,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'Частичный выкуп при выдаче посылки',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 50,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'За пересылку громоздкой посылки',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => DeliveryType::PointPoint,
                'percentage_value' => null,
                'price_cops' => 200,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'За пересылку громоздкой посылки',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => DeliveryType::PointDoor,
                'percentage_value' => null,
                'price_cops' => 400,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->business()
            ->state([
                'name' => 'Пересылка почтового денежного перевода наложенного платежа',
                'calculation_type' => CalculationType::PercentageFromCashOnDeliveryValue,
                'delivery_type' => null,
                'percentage_value' => 18,
                'price_cops' => null,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        AdditionalCharge::factory()
            ->nonBusiness()
            ->state([
                'name' => 'Хранение регистрируемого почтового отправления (в т.ч. поступившего на возврат отправителю) свыше 7 календарных дней',
                'calculation_type' => CalculationType::Fixed,
                'delivery_type' => null,
                'percentage_value' => null,
                'price_cops' => 40,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
    }
}
