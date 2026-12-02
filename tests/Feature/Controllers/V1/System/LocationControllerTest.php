<?php

namespace Tests\Feature\Controllers\V1\System;

use App\Enums\System\LocationStatus;
use App\Enums\System\LocationType;
use App\Models\HR\Employee;
use App\Models\System\Location;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class LocationControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    public function test_it_show_locations_list(): void
    {
        Location::factory()->count(10)->create();

        $response = $this->getJson(route('api.v1.system.locations.index'));
        $response->assertOk();
        $response->assertJsonCount(10, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'type',
                'number',
                'city',
                'street',
                'house_number',
                'housing_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_status(): void
    {
        Location::factory()->count(5)->create();
        Location::factory()->count(3)->temporaryClosed()->create();

        $response = $this->getJson(route('api.v1.system.locations.index', [
            'status' => LocationStatus::Active->value,
        ]));
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'type',
                'number',
                'city',
                'street',
                'house_number',
                'housing_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_type(): void
    {
        Location::factory()->count(5)->create();
        Location::factory()->count(3)->warehouse()->create();

        $response = $this->getJson(route('api.v1.system.locations.index', [
            'type' => LocationType::PostalPoint->value,
        ]));
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'type',
                'number',
                'city',
                'street',
                'house_number',
                'housing_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_number(): void
    {
        Location::factory()->count(5)->create();
        Location::factory()->state([
            'number' => 123,
        ])->create();

        $response = $this->getJson(route('api.v1.system.locations.index', [
            'number' => 123,
        ]));
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'type',
                'number',
                'city',
                'street',
                'house_number',
                'housing_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_show_location_details(): void
    {
        $location = Location::factory()->create();

        $response = $this->getJson(route('api.v1.system.locations.show', [
            'id' => $location->id,
        ]));
        $response->assertOk();
        $response->assertJson([
            'id' => $location->id,
            'status' => $location->status->value,
            'type' => $location->type->value,
            'number' => $location->number,
            'city' => $location->city,
            'street' => $location->street,
            'house_number' => $location->house_number,
            'housing_number' => $location->housing_number,
        ]);
    }

    public function test_it_creates_new_location(): void
    {
        $response = $this->postJson(route('api.v1.system.locations.store', [
            'type' => LocationType::PostalPoint->value,
            'number' => 10,
            'city' => 'Гомель',
            'street' => 'ул. Кирова',
            'house_number' => 12,
            'metadata' => [
                'max_capacity' => 100,
                'max_weight' => 30,
            ],
        ]));
        $response->assertCreated();
        $response->assertJson([
            'status' => LocationStatus::Draft->value,
            'type' => LocationType::PostalPoint->value,
            'number' => 10,
            'city' => 'Гомель',
            'street' => 'ул. Кирова',
            'house_number' => 12,
        ]);
    }

    public function test_it_updates_location(): void
    {
        $location = Location::factory()->create();

        $response = $this->putJson(route('api.v1.system.locations.update', [
            'id' => $location->id,
            'status' => LocationStatus::Active->value,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'status' => LocationStatus::Active->value,
        ]);
    }

    public function test_it_updates_location_keeping_its_own_number(): void
    {
        $location = Location::factory()->create();

        $response = $this->putJson(route('api.v1.system.locations.update', ['id' => $location->id]), [
            'number' => $location->number,
            'status' => LocationStatus::Closed->value,
        ]);
        $response->assertNoContent();
        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'status' => LocationStatus::Closed->value,
        ]);
    }

    public function test_it_deletes_location(): void
    {
        $location = Location::factory()->create();
        $employee = Employee::factory()->state([
            'metadata' => [
                'location_id' => $location->id,
            ],
        ])->create();

        $response = $this->deleteJson(route('api.v1.system.locations.destroy', [
            'id' => $location->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseMissing('locations', [
            'id' => $location->id,
        ]);
        $this->assertEquals([], $employee->fresh()->metadata);
    }
}
