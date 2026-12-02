<?php

declare(strict_types=1);

namespace Tests;

use App\Models\BusinessCustomer;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class TestCaseWithAuthorizedBusinessCustomer extends TestCase
{
    protected BusinessCustomer $currentBusinessCustomer;

    public function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->businessCustomer()->create();
        Sanctum::actingAs($user);
        $this->currentBusinessCustomer = $user->businessCustomer;
    }
}
