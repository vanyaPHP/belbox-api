<?php

declare(strict_types=1);

namespace Controllers\V1;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    public function test_customer_successful_login(): void
    {
        $user = User::factory()->customer()->state([
            'password' => 'password',
        ])->create();

        $response = $this->postJson(route('api.v1.login'), [
            'phone_number' => $user->customer->phone_number,
            'password' => 'password',
            'is_business_customer' => false,
        ]);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token',
        ]);
    }

    public function test_customer_failed_login(): void
    {
        $response = $this->postJson(route('api.v1.login'), [
            'phone_number' => '+375291110012',
            'password' => 'password',
            'is_business_customer' => false,
        ]);
        $response->assertStatus(422);
        $response->assertJsonStructure([
            'error',
        ]);
    }

    public function test_business_customer_successful_login(): void
    {
        $user = User::factory()->businessCustomer()->state([
            'password' => 'password',
        ])->create();

        $response = $this->postJson(route('api.v1.login'), [
            'phone_number' => $user->businessCustomer->contact_phone_number,
            'password' => 'password',
            'is_business_customer' => true,
        ]);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token',
        ]);
    }

    public function test_business_customer_failed_login(): void
    {
        $response = $this->postJson(route('api.v1.login'), [
            'phone_number' => '+375291110012',
            'password' => 'password',
            'is_business_customer' => true,
        ]);
        $response->assertStatus(422);
        $response->assertJsonStructure([
            'error',
        ]);
    }

    public function test_customer_successful_registration(): void
    {
        $response = $this->postJson(route('api.v1.register'), [
            'full_name' => 'Example Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'is_business_customer' => false,
            'phone_number' => '+375291110012',
            'city' => 'Minsk',
            'street' => 'Nemiga',
            'house_number' => 7,
            'housing_number' => 2,
            'apartment_number' => 78,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'full_name' => 'Example Customer',
            'email' => 'customer@example.com',
        ]);
        $this->assertDatabaseHas('customers', [
            'phone_number' => '+375291110012',
            'city' => 'Minsk',
            'street' => 'Nemiga',
            'house_number' => 7,
            'housing_number' => 2,
            'apartment_number' => 78,
        ]);
    }

    public function test_customer_failed_registration(): void
    {
        $response = $this->postJson(route('api.v1.register'), [
            'full_name' => 'Example Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'is_business_customer' => false,
            'phone_number' => '+375291110012',
            'city' => 'Minsk',
            'street' => 'Nemiga',
        ]);
        $response->assertStatus(422);
    }

    public function test_business_customer_successfully_registration(): void
    {
        $response = $this->postJson(route('api.v1.register'), [
            'full_name' => 'Example Business Customer',
            'email' => 'business_customer@example.com',
            'password' => 'password',
            'is_business_customer' => true,
            'company_name' => 'Company Name',
            'upn' => '123456789',
            'company_address' => 'Company Address',
            'iban' => 'BY12345678912345678913654793',
            'contact_phone_number' => '+375291110012',
        ]);
        $response->assertStatus(202);
    }

    public function test_business_customer_failed_registration(): void
    {
        $response = $this->postJson(route('api.v1.register'), [
            'full_name' => 'Example Business Customer',
            'email' => 'business_customer@example.com',
            'password' => 'password',
            'is_business_customer' => true,
            'company_name' => 'Company Name',
            'upn' => '123456789',
            'company_address' => 'Company Address',
            'iban' => 'BY12345678912345678913654793',
        ]);
        $response->assertStatus(422);
    }

    public function test_customer_get_own_details(): void
    {
        $user = User::factory()->customer()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.v1.me'));
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
            ],
            'customer' => [
                'id' => $user->customer->id,
                'phone_number' => $user->customer->phone_number,
                'city' => $user->customer->city,
                'street' => $user->customer->street,
                'house_number' => $user->customer->house_number,
                'housing_number' => $user->customer->housing_number,
                'apartment_number' => $user->customer->apartment_number,
                'created_at' => $user->customer->created_at->format('Y-m-d'),
            ],
            'business_customer' => null,
        ]);
    }

    public function test_business_customer_get_own_details(): void
    {
        $user = User::factory()->businessCustomer()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.v1.me'));
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
            ],
            'customer' => null,
            'business_customer' => [
                'id' => $user->businessCustomer->id,
                'company_name' => $user->businessCustomer->company_name,
                'upn' => $user->businessCustomer->upn,
                'company_address' => $user->businessCustomer->company_address,
                'iban' => $user->businessCustomer->iban,
                'contact_phone_number' => $user->businessCustomer->contact_phone_number,
                'is_approved' => $user->businessCustomer->is_approved,
                'api_token' => $user->businessCustomer->api_token,
                'created_at' => $user->businessCustomer->created_at->format('Y-m-d'),
            ],
        ]);
    }
}
