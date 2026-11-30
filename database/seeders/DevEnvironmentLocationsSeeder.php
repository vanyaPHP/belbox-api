<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\System\Location;
use Illuminate\Database\Seeder;

class DevEnvironmentLocationsSeeder extends Seeder
{
    public function run(): void
    {
        Location::factory()->state([
            'number' => '1',
            'city' => 'Минск',
            'street' => 'ул. Монтажников',
            'house_number' => 2,
        ])->create();

        Location::factory()->state([
            'number' => '92',
            'city' => 'Минск',
            'street' => 'ул. Уманская',
            'house_number' => 54,
        ])->create();

        Location::factory()->temporaryClosed()->state([
            'number' => '314',
            'city' => 'Минск',
            'street' => 'ул. Кульман',
            'house_number' => 72,
            'housing_number' => 5,
        ])->create();

        Location::factory()->state([
            'number' => '65',
            'city' => 'Брест',
            'street' => 'Варшавское шоссе',
            'house_number' => 11,
        ])->create();

        Location::factory()->draft()->state([
            'number' => '152',
            'city' => 'Брест',
            'street' => 'ул. Московская',
            'house_number' => 342,
        ])->create();

        Location::factory()->state([
            'number' => '63',
            'city' => 'Гродно',
            'street' => 'пр-т. Янки Купалы',
            'house_number' => 82,
        ])->create();

        Location::factory()->closed()->state([
            'number' => '453',
            'city' => 'Гродно',
            'street' => 'ул. Дзержинского',
            'house_number' => 101,
        ])->create();

        Location::factory()->state([
            'number' => '190',
            'city' => 'Гомель',
            'street' => 'пр-т. Речицкий',
            'house_number' => 5,
            'housing_number' => 1,
        ])->create();

        Location::factory()->draft()->state([
            'number' => '193',
            'city' => 'Гомель',
            'street' => 'ул. Кирова',
            'house_number' => 25,
        ])->create();

        Location::factory()->state([
            'number' => '62',
            'city' => 'Могилев',
            'street' => 'ул. Гагарина',
            'house_number' => 79,
        ])->create();

        Location::factory()->temporaryClosed()->state([
            'number' => '488',
            'city' => 'Могилев',
            'street' => 'Гомельское шоссе',
            'house_number' => 55,
            'housing_number' => 1,
        ])->create();

        Location::factory()->state([
            'number' => '64',
            'city' => 'Витебск',
            'street' => 'пр-т. Московский',
            'house_number' => 130,
        ])->create();

        Location::factory()->closed()->state([
            'number' => '208',
            'city' => 'Витебск',
            'street' => 'пр-т. Фрунзе',
            'house_number' => 37,
        ])->create();

        Location::factory()->warehouse()->state([
            'number' => '4',
            'city' => 'Минск',
            'street' => 'ул. Монтажников',
            'house_number' => 2,
            'housing_number' => 4,
        ])->create();

        Location::factory()->warehouse()->state([
            'number' => '2',
            'city' => 'Минск',
            'street' => 'Луговослободской сельсовет',
            'house_number' => 1,
        ])->create();

        Location::factory()->warehouse()->draft()->state([
            'number' => '3',
            'city' => 'Минск',
            'street' => 'Новодворский сельсовет',
            'house_number' => 1,
        ])->create();

        Location::factory()->warehouse()->temporaryClosed()->state([
            'number' => '5',
            'city' => 'Минск',
            'street' => 'Валерьяново, ул. Лесная',
            'house_number' => 1,
        ])->create();

        Location::factory()->warehouse()->closed()->state([
            'number' => '6',
            'city' => 'Барановичи',
            'street' => 'Промзона Боровцы',
            'house_number' => 1,
        ])->create();
    }
}
