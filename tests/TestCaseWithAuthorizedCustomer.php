<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Customer;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class TestCaseWithAuthorizedCustomer extends TestCase
{
    protected Customer $currentCustomer;

    public function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->customer()->create();
        Sanctum::actingAs($user);
        $this->currentCustomer = $user->customer;
    }
}
