<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\V1\System;

use App\Enums\System\StorageCellType;
use App\Models\System\Location;
use App\Models\System\StorageCell;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class StorageCellControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    public function test_it_lists_storage_cells(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(5)->create([
            'location_id' => $location->id,
        ]);

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
        ]));
        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'location_id',
                    'code',
                    'type',
                    'max_parcels',
                    'is_active',
                    'created_at',
                    'updated_at',
                ]
            ],
        ]);
    }

    public function test_it_lists_with_code_filter(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(5)->create([
            'location_id' => $location->id,
        ]);
        StorageCell::factory()->count(1)->create([
            'location_id' => $location->id,
            'code' => 'Not repeat me',
        ]);

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
            'code' => 'Not repeat me',
        ]));
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'location_id',
                    'code',
                    'type',
                    'max_parcels',
                    'is_active',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_it_lists_with_type_filter(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
            'type' => StorageCellType::Cell,
        ]);
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
            'type' => StorageCellType::Shelf,
        ]);

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
            'type' => StorageCellType::Shelf,
        ]));
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'location_id',
                    'code',
                    'type',
                    'max_parcels',
                    'is_active',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_it_lists_with_is_active_filter(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
            'is_active' => true,
        ]);
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
            'is_active' => false,
        ]);

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
            'is_active' => false,
        ]));
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'location_id',
                    'code',
                    'type',
                    'max_parcels',
                    'is_active',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_it_lists_for_warehouse_manager(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
        ]);

        Sanctum::actingAs(User::factory()->warehouseManager([
            'metadata' => [
                'location_id' => $location->id,
            ]
        ])->create());

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
        ]));
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'location_id',
                    'code',
                    'type',
                    'max_parcels',
                    'is_active',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_it_rejects_listing_for_non_warehouse_manager(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());
        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => 'aa',
        ]));
        $response->assertForbidden();
    }

    public function test_it_rejects_listing_for_manager_from_another_warehouse(): void
    {
        $location = Location::factory()->create();
        StorageCell::factory()->count(3)->create([
            'location_id' => $location->id,
        ]);

        Sanctum::actingAs(User::factory()->warehouseManager([
            'metadata' => [
                'location_id' => Location::factory(),
            ]
        ])->create());

        $response = $this->getJson(route('api.v1.system.locations.storage-cells.index', [
            'id' => $location->id,
        ]));
        $response->assertForbidden();
    }

    public function test_it_creates_storage_cell(): void
    {
        $location = Location::factory()->create();

        $payload = [
            'code' => 'A-1',
            'type' => StorageCellType::Cell,
            'max_parcels' => 1,
        ];

        $response = $this->postJson(route('api.v1.system.locations.storage-cells.store', [
            'id' => $location->id,
        ]), $payload);
        $response->assertCreated();
        $this->assertDatabaseHas('storage_cells', [
            ...$payload,
            'location_id' => $location->id,
        ]);
    }

    public function test_it_fails_to_create_storage_cell_with_max_parcels_not_equal_to_one_on_cell_creation(): void
    {
        $location = Location::factory()->create();

        $payload = [
            'code' => 'A-1',
            'type' => StorageCellType::Cell,
            'max_parcels' => 15,
        ];

        $response = $this->postJson(route('api.v1.system.locations.storage-cells.store', [
            'id' => $location->id,
        ]), $payload);
        $response->assertUnprocessable();
    }

    public function test_it_updates_storage_cell(): void
    {
        $location = Location::factory()->create();
        $storageCell = StorageCell::factory()->create([
            'location_id' => $location->id,
            'code' => 'A-1',
            'type' => StorageCellType::Cell,
            'max_parcels' => 1,
        ]);

        $payload = [
            'code' => 'A-2'
        ];

        $response = $this->putJson(route('api.v1.system.locations.storage-cells.update', [
            'id' => $location->id,
            'storageCellId' => $storageCell->id,
        ]), $payload);
        $response->assertNoContent();
        $this->assertDatabaseHas('storage_cells', [
            ...$payload,
            'location_id' => $location->id,
        ]);
    }

    public function test_it_fails_to_update_storage_cell_with_max_parcels_not_equal_to_one_on_cell_update(): void
    {
        $location = Location::factory()->create();
        $storageCell = StorageCell::factory()->create([
            'location_id' => $location->id,
            'code' => 'A-1',
            'type' => StorageCellType::Cell,
            'max_parcels' => 1,
        ]);

        $payload = [
            'code' => 'A-2',
            'max_parcels' => 15,
        ];

        $response = $this->putJson(route('api.v1.system.locations.storage-cells.update', [
            'id' => $location->id,
            'storageCellId' => $storageCell->id,
        ]), $payload);
        $response->assertUnprocessable();
    }

    public function test_warehouse_manager_can_update_is_active_flag(): void
    {
        $location = Location::factory()->create();
        $storageCell = StorageCell::factory()->create([
            'location_id' => $location->id,
        ]);

        Sanctum::actingAs(User::factory()->warehouseManager([
            'metadata' => [
                'location_id' => $location->id,
            ]
        ])->create());

        $response = $this->putJson(route('api.v1.system.locations.storage-cells.update', [
            'id' => $location->id,
            'storageCellId' => $storageCell->id,
        ]), ['is_active' => false]);
        $response->assertNoContent();
        $this->assertDatabaseHas('storage_cells', [
            'id' => $storageCell->id,
            'is_active' => false,
        ]);
    }

    public function test_it_rejects_update_from_warehouse_manager_if_more_than_is_active_flag_passed(): void
    {
        $location = Location::factory()->create();
        $storageCell = StorageCell::factory()->create([
            'location_id' => $location->id,
        ]);

        Sanctum::actingAs(User::factory()->warehouseManager([
            'metadata' => [
                'location_id' => $location->id,
            ]
        ])->create());

        $response = $this->putJson(route('api.v1.system.locations.storage-cells.update', [
            'id' => $location->id,
            'storageCellId' => $storageCell->id,
        ]), ['is_active' => false, 'code' => 'ABC-2']);
        $response->assertForbidden();
    }

    public function test_it_deletes_storage_cell(): void
    {
        $location = Location::factory()->create();
        $storageCell = StorageCell::factory()->create([
            'location_id' => $location->id,
        ]);

        $response = $this->deleteJson(route('api.v1.system.locations.storage-cells.destroy', [
            'id' => $location->id,
            'storageCellId' => $storageCell->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseMissing('storage_cells', [
            'id' => $storageCell->id,
        ]);
    }
}
