<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'phone_number' => '+375'
                . fake()->randomElement(['25', '29', '33', '44'])
                . fake()->numerify('#######'),
            'city' => fake()->city(),
            'street' => fake()->streetName(),
            'house_number' => fake()->numberBetween(1, 500),
            'housing_number' => null,
            'apartment_number' => fake()->numberBetween(1, 1000),
        ];
    }
}
