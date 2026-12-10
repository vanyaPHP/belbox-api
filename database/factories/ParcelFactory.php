<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DeliveryType;
use App\Enums\ParcelStatus;
use App\Enums\PayerType;
use App\Models\Parcel;
use App\Models\System\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parcel>
 */
class ParcelFactory extends Factory
{
    protected $model = Parcel::class;

    public function definition(): array
    {
        return [
            'original_id' => null,
            'status' => ParcelStatus::Created,
            'tracking_number' => Parcel::generateTrackingNumber(),
            'sender_id' => User::factory()->customer(),
            'receiver_full_name' => fake()->name(),
            'receiver_phone_number' => '+375'
                . fake()->randomElement(['25', '29', '33', '44'])
                . fake()->numerify('#######'),
            'receiver_email' => fake()->email(),
            'weight_grams' => fake()->numberBetween(1000, 5000),
            'length_sm' => fake()->numberBetween(1, 100),
            'width_sm' => fake()->numberBetween(1, 100),
            'height_sm' => fake()->numberBetween(1, 100),
            'delivery_type' => fake()->randomElement(DeliveryType::cases()),
            'start_location_id' => Location::factory(),
            'current_location_id' => null,
            'finish_location_id' => Location::factory(),
            'current_cell_id' => null,
            'city' => null,
            'street' => null,
            'house_number' => null,
            'housing_number' => null,
            'apartment_number' => null,
            'shipment_payer' => PayerType::Sender,
            'cash_on_delivery_payer' => PayerType::Receiver,
            'services' => [],
            'accepted_at' => null,
            'issued_at' => null,
        ];
    }
}
