<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\System\PackageTariff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DevEnvironmentPackageTariffsSeeder extends Seeder
{
    private string $availableFrom;
    private string $availableTo;

    private array $names = [
        'Упаковка отправления в картонную коробку с опечатыванием фирменным скотчем',
        'Упаковка отправления в пакет',
        'Упаковка отправления в картон без опечатывания фирменным скотчем',
    ];

    private array $subTitles = [
        [
            'картонная коробка 165 х 115 х 50 мм' => 110,
            'картонная коробка 200 х 150 х 100 мм' => 135,
            'картонная коробка 270 х 175 х 60 мм' => 170,
            'картонная коробка 240 х 240 х 200 мм' => 210,
            'картонная коробка 300 х 125 х 120 мм' => 135,
            'картонная коробка 300 х 200 х 100 мм' => 235,
            'картонная коробка 400 х 300 х 200 мм' => 360,
            'картонная коробка повышенной прочности 350 х 250 х 250 мм' => 420,
            'картонная коробка повышенной прочности 400 х 300 х 200 мм' => 460,
            'картонная коробка повышенной прочности 400 х 400 х 400 мм' => 530,
            'картонная коробка повышенной прочности 500 х 300 х 80 мм' => 460,
            'картонная коробка повышенной прочности 600 х 400 х 200 мм' => 690,
            'картонная коробка повышенной прочности 600 х 600 х 400 мм' => 910,
            'тубус картонный 600 х 150 х 100 мм' => 260,
            'тубус картонный 900 х 200 х 150 мм' => 360,
        ],
        [
            'пакет с воздушно-пузырчатой пленкой CD 160 х 180 мм' => 85,
            'пакет с воздушно-пузырчатой пленкой D/1 180 х 260 мм' => 115,
            'пакет с воздушно-пузырчатой пленкой G/4 240 х 330 мм' => 145,
            'пакет с воздушно-пузырчатой пленкой K/7 350 х 470 мм' => 225,
            'курьерский пакет 180 х 110 мм' => 35,
            'курьерский пакет 220 х 150 мм' => 50,
            'курьерский пакет 350 х 250 мм' => 65,
            'курьерский пакет 450 х 350 мм' => 85,
        ],
        [
            'гофролист картонный, 600 x 600 мм' => 210,
        ],
    ];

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
        foreach ($this->names as $index => $name) {
            foreach ($this->subTitles[$index] as $subTitle => $price) {
                PackageTariff::factory()
                    ->nonBusiness()
                    ->state([
                        'name' => $name,
                        'subtitle' => $subTitle,
                        'price_cops' => $price,
                        'available_from' => $this->availableFrom,
                        'available_to' => $this->availableTo,
                    ])
                    ->create();
            }
        }
    }

    public function createBusinessTariffs(): void
    {
        foreach ($this->names as $index => $name) {
            foreach ($this->subTitles[$index] as $subTitle => $price) {
                PackageTariff::factory()
                    ->business()
                    ->state([
                        'name' => $name,
                        'subtitle' => $subTitle,
                        'price_cops' => $price,
                        'available_from' => $this->availableFrom,
                        'available_to' => $this->availableTo,
                    ])
                    ->create();
            }
        }
    }
}
