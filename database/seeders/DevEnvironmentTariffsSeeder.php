<?php

namespace Database\Seeders;

use App\Models\System\Tariff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DevEnvironmentTariffsSeeder extends Seeder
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
        $this->createNonBusinessTariffs();
        $this->createBusinessTariffs();
    }

    public function createNonBusinessTariffs(): void
    {
        Tariff::factory()
            ->nonBusiness()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 10,
                'max_weight_grams' => 1000,
                'price_cops' => 591,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->nonBusiness()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 10,
                'max_weight_grams' => 1000,
                'price_cops' => 1116,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->nonBusiness()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 1010,
                'max_weight_grams' => 2000,
                'price_cops' => 681,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->nonBusiness()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 1010,
                'max_weight_grams' => 2000,
                'price_cops' => 1206,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->nonBusiness()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 2010,
                'max_weight_grams' => 5000,
                'price_cops' => 797,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->nonBusiness()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 2010,
                'max_weight_grams' => 5000,
                'price_cops' => 1322,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->nonBusiness()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 5010,
                'max_weight_grams' => 10000,
                'price_cops' => 1171,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->nonBusiness()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 5010,
                'max_weight_grams' => 10000,
                'price_cops' => 1696,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
    }

    public function createBusinessTariffs(): void
    {
        Tariff::factory()
            ->business()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 10,
                'max_weight_grams' => 1000,
                'price_cops' => 505,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->business()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 10,
                'max_weight_grams' => 1000,
                'price_cops' => 1055,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->business()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 1010,
                'max_weight_grams' => 2000,
                'price_cops' => 582,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->business()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 1010,
                'max_weight_grams' => 2000,
                'price_cops' => 1132,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->business()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 2010,
                'max_weight_grams' => 5000,
                'price_cops' => 681,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->business()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 2010,
                'max_weight_grams' => 5000,
                'price_cops' => 1231,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();

        Tariff::factory()
            ->business()
            ->pointPoint()
            ->state([
                'min_weight_grams' => 5010,
                'max_weight_grams' => 10000,
                'price_cops' => 1000,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
        Tariff::factory()
            ->business()
            ->pointDoor()
            ->state([
                'min_weight_grams' => 5010,
                'max_weight_grams' => 10000,
                'price_cops' => 1550,
                'available_from' => $this->availableFrom,
                'available_to' => $this->availableTo,
            ])
            ->create();
    }
}
