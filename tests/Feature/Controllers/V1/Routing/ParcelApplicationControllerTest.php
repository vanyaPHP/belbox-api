<?php

declare(strict_types=1);

namespace Controllers\V1\Routing;

use App\Enums\ParcelStatus;
use App\Enums\System\StorageCellType;
use App\Http\Resources\System\LocationResource;
use App\Models\Parcel;
use App\Models\System\StorageCell;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedRoutingManager;

class ParcelApplicationControllerTest extends TestCaseWithAuthorizedRoutingManager
{
    public function test_it_lists_parcel_applications(): void
    {
        Parcel::factory()->count(5)->create();

        $response = $this->getJson(route('api.v1.routing.parcel-applications.index'));
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'weight_grams',
                    'length_sm',
                    'width_sm',
                    'height_sm',
                    'start_location',
                    'finish_location',
                    'city',
                    'street',
                    'house_number',
                    'housing_number',
                    'apartment_number',
                ],
            ],
        ]);
    }

    public function test_it_shows_parcel_application_details_with_location_load(): void
    {
        $parcel = Parcel::factory()->create();

        StorageCell::factory()->count(3)->create([
            'location_id' => $parcel->start_location_id,
            'type' => StorageCellType::Cell,
        ]);
        StorageCell::factory()->count(3)->create([
            'location_id' => $parcel->start_location_id,
            'type' => StorageCellType::Shelf,
        ]);
        StorageCell::factory()->count(1)->create([
            'location_id' => $parcel->start_location_id,
            'type' => StorageCellType::Rack,
        ]);
        StorageCell::factory()->count(3)->create([
            'location_id' => $parcel->start_location_id,
            'is_active' => false,
        ]);

        $response = $this->getJson(route('api.v1.routing.parcel-applications.show', [
            'id' => $parcel->id,
        ]));
        $response->assertOk();
        $response->assertJsonFragment([
            'parcel_application' => [
                'id' => $parcel->id,
                'weight_grams' => $parcel->weight_grams,
                'length_sm' => $parcel->length_sm,
                'width_sm' => $parcel->width_sm,
                'height_sm' => $parcel->height_sm,
                'start_location' => [
                    'id' => $parcel->startLocation->id,
                    'status' => $parcel->startLocation->status->value,
                    'type' => $parcel->startLocation->type->value,
                    'number' => $parcel->startLocation->number,
                    'city' => $parcel->startLocation->city,
                    'street' => $parcel->startLocation->street,
                    'house_number' => $parcel->startLocation->house_number,
                    'housing_number' => $parcel->startLocation->housing_number,
                    'created_at' => $parcel->startLocation->created_at->utc(),
                    'updated_at' => $parcel->startLocation->updated_at->utc(),
                ],
                'finish_location' => [
                    'id' => $parcel->finishLocation->id,
                    'status' => $parcel->finishLocation->status->value,
                    'type' => $parcel->finishLocation->type->value,
                    'number' => $parcel->finishLocation->number,
                    'city' => $parcel->finishLocation->city,
                    'street' => $parcel->finishLocation->street,
                    'house_number' => $parcel->finishLocation->house_number,
                    'housing_number' => $parcel->finishLocation->housing_number,
                    'created_at' => $parcel->finishLocation->created_at->utc(),
                    'updated_at' => $parcel->finishLocation->updated_at->utc(),
                ],
                'city' => $parcel->city,
                'street' => $parcel->street,
                'house_number' => $parcel->house_number,
                'housing_number' => $parcel->housing_number,
                'apartment_number' => $parcel->apartment_number,
            ],
            'location_load_info' => [
                'available_cells' => 3,
                'available_shelves' => 3,
                'available_racks' => 1,
                'total_available_units' => 7,
                'unavailable_units' => 3,
            ],
        ]);
    }

    public function test_it_approves_parcel_application(): void
    {
        $parcel = Parcel::factory()->create();

        $response = $this->postJson(route('api.v1.routing.parcel-applications.approve', [
            'id' => $parcel->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseHas('parcels', [
            'id' => $parcel->id,
            'status' => ParcelStatus::ReadyToAccept,
        ]);
        $this->assertDatabaseHas('parcel_status_history', [
            'parcel_id' => $parcel->id,
            'old_status' => ParcelStatus::Created,
            'new_status' => ParcelStatus::ReadyToAccept,
            'description' => ParcelStatus::ReadyToAccept->description(),
            'changed_by' => auth('sanctum')->user()->id,
        ]);
    }

    public function test_it_rejects_parcel_application(): void
    {
        $parcel = Parcel::factory()->create();

        $response = $this->postJson(route('api.v1.routing.parcel-applications.reject', [
            'id' => $parcel->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseHas('parcels', [
            'id' => $parcel->id,
            'status' => ParcelStatus::Rejected,
        ]);
        $this->assertDatabaseHas('parcel_status_history', [
            'parcel_id' => $parcel->id,
            'old_status' => ParcelStatus::Created,
            'new_status' => ParcelStatus::Rejected,
            'description' => ParcelStatus::Rejected->description(),
            'changed_by' => auth('sanctum')->user()->id,
        ]);
    }
}
