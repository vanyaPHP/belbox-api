<?php

declare(strict_types=1);

namespace Tests\Unit\Observers;

use App\Enums\ParcelStatus;
use App\Models\Parcel;
use Tests\TestCase;

class ParcelObserverTest extends TestCase
{
    public function test_it_creates_parcel_with_history(): void
    {
        $parcel = Parcel::factory()->create();
        $this->assertDatabaseHas('parcels', [
            'sender_id' => $parcel->sender_id,
            'status' => ParcelStatus::Created,
        ]);
        $this->assertDatabaseHas('parcel_status_history', [
            'parcel_id' => $parcel->id,
            'old_status' => null,
            'new_status' => ParcelStatus::Created,
            'description' => ParcelStatus::Created->description(),
        ]);
    }

    public function test_it_updates_parcel_with_history(): void
    {
        $parcel = Parcel::factory()->create();
        $this->assertDatabaseHas('parcels', [
            'sender_id' => $parcel->sender_id,
            'status' => ParcelStatus::Created,
        ]);
        $this->assertDatabaseHas('parcel_status_history', [
            'parcel_id' => $parcel->id,
            'old_status' => null,
            'new_status' => ParcelStatus::Created,
            'description' => ParcelStatus::Created->description(),
            'changed_by' => $parcel->sender_id,
        ]);

        $parcel->update(['status' => ParcelStatus::ReadyToAccept]);
        $this->assertDatabaseHas('parcel_status_history', [
            'parcel_id' => $parcel->id,
            'old_status' => ParcelStatus::Created,
            'new_status' => ParcelStatus::ReadyToAccept,
            'description' => ParcelStatus::ReadyToAccept->description(),
            'changed_by' => null,
        ]);
    }
}
