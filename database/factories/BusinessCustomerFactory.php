<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BusinessCustomer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessCustomer>
 */
class BusinessCustomerFactory extends Factory
{
    protected $model = BusinessCustomer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_name' => fake()->company(),
            'upn' => fake()->unique()->numerify('#########'),
            'company_address' => fake()->address(),
            'iban' => fake()->unique()->iban('BY'),
            'contact_phone_number' => '+375'
                . fake()->randomElement(['25', '29', '33', '44'])
                . fake()->numerify('#######'),
            'is_approved' => true,
            'api_token' => null,
        ];
    }

    public function withApprovalFlag(bool $isApproved): static
    {
        return $this->state(fn () => ['is_approved' => $isApproved]);
    }

    public function notApproved(): static
    {
        return $this->withApprovalFlag(false);
    }

    public function approved(): static
    {
        return $this->withApprovalFlag(true);
    }
}
