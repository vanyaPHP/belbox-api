<?php

declare(strict_types=1);

namespace Tests;

use App\Models\System\Location;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class TestCaseWithAuthorizedWarehouseManager extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->warehouseManager([
            'metadata' => [
                'location_id' => Location::factory(),
            ],
        ])->create();

        Sanctum::actingAs($user);
    }
}
