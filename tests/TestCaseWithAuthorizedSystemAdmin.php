<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Laravel\Sanctum\Sanctum;

class TestCaseWithAuthorizedSystemAdmin extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->systemAdmin()->create();
        Sanctum::actingAs($user);
    }
}
