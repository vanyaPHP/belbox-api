<?php

namespace Tests\Feature\Controllers\V1\System;

use App\Enums\System\VehicleStatus;
use App\Models\HR\Employee;
use App\Models\System\Vehicle;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class VehicleControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    public function test_it_show_vehicles_list(): void
    {
        Vehicle::factory()->count(10)->create();

        $response = $this->getJson(route('api.v1.system.vehicles.index'));
        $response->assertOk();
        $response->assertJsonCount(10, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'make',
                'model',
                'plate_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_status(): void
    {
        Vehicle::factory()->count(5)->create();
        Vehicle::factory()->count(3)->inactive()->create();

        $response = $this->getJson(route('api.v1.system.vehicles.index', [
            'status' => VehicleStatus::Active->value,
        ]));
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'status',
                'make',
                'model',
                'plate_number',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_plate_number(): void
    {
        Vehicle::factory()->state([
            'plate_number' => '0000 AA-0',
        ])->create();
        Vehicle::factory()->count(3)->create();

        $response = $this->getJson(route('api.v1.system.vehicles.index', [
            'plate_number' => '0000 AA-0',
        ]));
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
    }

    public function test_it_show_vehicle_details(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->getJson(route('api.v1.system.vehicles.show', [
            'id' => $vehicle->id,
        ]));
        $response->assertOk();
        $response->assertJson([
            'id' => $vehicle->id,
            'status' => $vehicle->status->value,
            'make' => $vehicle->make,
            'model' => $vehicle->model,
            'plate_number' => $vehicle->plate_number,
        ]);
    }

    public function test_it_creates_new_vehicle(): void
    {
        $response = $this->postJson(route('api.v1.system.vehicles.store', [
            'make' => 'Ford',
            'model' => 'Transit',
            'plate_number' => '0000 AA-0',
        ]));
        $response->assertCreated();
        $response->assertJson([
            'status' => VehicleStatus::Draft->value,
            'make' => 'Ford',
            'model' => 'Transit',
            'plate_number' => '0000 AA-0',
        ]);
    }

    public function test_it_updates_vehicle(): void
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->putJson(route('api.v1.system.vehicles.update', [
            'id' => $vehicle->id,
            'status' => VehicleStatus::Active->value,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'status' => VehicleStatus::Active->value,
        ]);
    }

    public function test_it_deletes_vehicle(): void
    {
        $vehicle = Vehicle::factory()->create();

        $employee = Employee::factory()->state([
            'metadata' => [
                'vehicle_id' => $vehicle->id,
            ],
        ])->create();

        $response = $this->deleteJson(route('api.v1.system.vehicles.destroy', [
            'id' => $vehicle->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseMissing('vehicles', [
            'id' => $vehicle->id,
        ]);
        $this->assertEquals([], $employee->fresh()->metadata);
    }
}
