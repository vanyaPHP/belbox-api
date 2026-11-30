<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\V1\System;

use App\Enums\DeliveryType;
use App\Models\System\Tariff;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class TariffControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    private const array STRUCTURE = [
        'id',
        'is_business',
        'min_weight_grams',
        'max_weight_grams',
        'price_cops',
        'delivery_type',
        'available_from',
        'available_to',
        'created_at',
        'updated_at',
    ];

    public function test_it_shows_tariffs_list_without_filters(): void
    {
        Tariff::factory()->count(3)->business()->create();
        Tariff::factory()->count(4)->nonBusiness()->create();

        $response = $this->getJson(route('api.v1.system.tariffs.index'));

        $response->assertOk();
        $response->assertJsonCount(7, 'data');
        $response->assertJsonStructure(['data' => ['*' => self::STRUCTURE], 'meta' => ['total']]);
    }

    public function test_it_orders_list_by_weight_range(): void
    {
        Tariff::factory()->state(['min_weight_grams' => 2010, 'max_weight_grams' => 5000])->create();
        Tariff::factory()->state(['min_weight_grams' => 10, 'max_weight_grams' => 1000])->create();
        Tariff::factory()->state(['min_weight_grams' => 1010, 'max_weight_grams' => 2000])->create();

        $response = $this->getJson(route('api.v1.system.tariffs.index'));

        $response->assertOk();
        $this->assertSame([10, 1010, 2010], array_column($response->json('data'), 'min_weight_grams'));
    }

    public function test_it_filters_list_by_business_flag(): void
    {
        Tariff::factory()->count(3)->business()->create();
        Tariff::factory()->count(4)->nonBusiness()->create();

        $this->getJson(route('api.v1.system.tariffs.index', ['is_business' => 1]))
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson(route('api.v1.system.tariffs.index', ['is_business' => 0]))
            ->assertOk()
            ->assertJsonCount(4, 'data');
    }

    public function test_it_filters_list_by_delivery_type(): void
    {
        Tariff::factory()->count(2)->pointPoint()->create();
        Tariff::factory()->count(5)->pointDoor()->create();

        $response = $this->getJson(route('api.v1.system.tariffs.index', [
            'delivery_type' => DeliveryType::PointDoor->value,
        ]));

        $response->assertOk();
        $response->assertJsonCount(5, 'data');
    }

    public function test_it_filters_list_by_weight_range(): void
    {
        Tariff::factory()->state(['min_weight_grams' => 0, 'max_weight_grams' => 1000])->create();
        Tariff::factory()->state(['min_weight_grams' => 1010, 'max_weight_grams' => 2000])->create();
        Tariff::factory()->state(['min_weight_grams' => 2010, 'max_weight_grams' => 5000])->create();

        $this->getJson(route('api.v1.system.tariffs.index', ['min_weight_grams' => 1000]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson(route('api.v1.system.tariffs.index', ['max_weight_grams' => 2000]))
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_it_filters_list_by_active_date(): void
    {
        Tariff::factory()->state(['available_from' => '2026-01-01', 'available_to' => '2026-06-30'])->create();
        Tariff::factory()->state(['available_from' => '2026-07-01', 'available_to' => '2026-12-31'])->create();

        $response = $this->getJson(route('api.v1.system.tariffs.index', ['active_on' => '2026-03-15']));

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.available_from', '2026-01-01');
    }

    public function test_it_shows_tariff_details(): void
    {
        $tariff = Tariff::factory()->create();

        $response = $this->getJson(route('api.v1.system.tariffs.show', ['id' => $tariff->id]));

        $response->assertOk();
        $response->assertJson([
            'id' => $tariff->id,
            'is_business' => $tariff->is_business,
            'min_weight_grams' => $tariff->min_weight_grams,
            'max_weight_grams' => $tariff->max_weight_grams,
            'price_cops' => $tariff->price_cops,
            'delivery_type' => $tariff->delivery_type->value,
            'available_from' => $tariff->available_from->format('Y-m-d'),
            'available_to' => $tariff->available_to->format('Y-m-d'),
        ]);
    }

    public function test_it_returns_not_found_for_unknown_tariff(): void
    {
        $this->getJson(route('api.v1.system.tariffs.show', ['id' => 'unknown']))
            ->assertNotFound();
    }

    public function test_it_creates_tariff(): void
    {
        $data = [
            'is_business' => true,
            'min_weight_grams' => 10,
            'max_weight_grams' => 1000,
            'price_cops' => 591,
            'delivery_type' => DeliveryType::PointPoint->value,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ];

        $response = $this->postJson(route('api.v1.system.tariffs.store'), $data);

        $response->assertCreated();
        $response->assertJson($data);
        $this->assertDatabaseHas('tariffs', ['price_cops' => 591, 'min_weight_grams' => 10]);
    }

    public function test_it_validates_ranges_on_create(): void
    {
        $response = $this->postJson(route('api.v1.system.tariffs.store'), [
            'is_business' => false,
            'min_weight_grams' => 2000,
            'max_weight_grams' => 1000,
            'price_cops' => -1,
            'delivery_type' => 'teleport',
            'available_from' => '2026-12-31',
            'available_to' => '2026-01-01',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['max_weight_grams', 'price_cops', 'delivery_type', 'available_to']);
    }

    public function test_it_updates_tariff(): void
    {
        $tariff = Tariff::factory()->pointPoint()->create();

        $response = $this->putJson(route('api.v1.system.tariffs.update', ['id' => $tariff->id]), [
            'price_cops' => 777,
            'delivery_type' => DeliveryType::PointDoor->value,
        ]);

        $response->assertNoContent();
        $this->assertDatabaseHas('tariffs', [
            'id' => $tariff->id,
            'price_cops' => 777,
            'delivery_type' => DeliveryType::PointDoor->value,
        ]);
    }

    public function test_it_updates_single_bound_against_stored_values(): void
    {
        $tariff = Tariff::factory()->state([
            'min_weight_grams' => 1000,
            'max_weight_grams' => 2000,
            'available_from' => '2026-01-01',
            'available_to' => '2026-06-30',
        ])->create();

        $this->putJson(route('api.v1.system.tariffs.update', ['id' => $tariff->id]), [
            'max_weight_grams' => 3000,
            'available_to' => '2026-12-31',
        ])->assertNoContent();

        $this->assertDatabaseHas('tariffs', ['id' => $tariff->id, 'max_weight_grams' => 3000]);
        $this->assertSame('2026-12-31', $tariff->fresh()->available_to->format('Y-m-d'));

        $this->putJson(route('api.v1.system.tariffs.update', ['id' => $tariff->id]), [
            'max_weight_grams' => 500,
            'available_to' => '2025-12-31',
        ])->assertJsonValidationErrors(['max_weight_grams', 'available_to']);
    }

    public function test_it_rejects_overlapping_tariff(): void
    {
        Tariff::factory()->nonBusiness()->pointPoint()->state([
            'min_weight_grams' => 10,
            'max_weight_grams' => 1000,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->create();

        $payload = [
            'is_business' => false,
            'min_weight_grams' => 500,
            'max_weight_grams' => 2000,
            'price_cops' => 700,
            'delivery_type' => DeliveryType::PointPoint->value,
            'available_from' => '2026-06-01',
            'available_to' => '2027-05-31',
        ];

        $this->postJson(route('api.v1.system.tariffs.store'), $payload)
            ->assertJsonValidationErrors(['available_from']);

        $this->postJson(route('api.v1.system.tariffs.store'), [...$payload, 'min_weight_grams' => 1010])
            ->assertCreated();
        $this->postJson(route('api.v1.system.tariffs.store'), [...$payload, 'min_weight_grams' => 10, 'max_weight_grams' => 1000, 'available_from' => '2027-01-01'])
            ->assertCreated();
        $this->postJson(route('api.v1.system.tariffs.store'), [...$payload, 'delivery_type' => DeliveryType::PointDoor->value])
            ->assertCreated();
        $this->postJson(route('api.v1.system.tariffs.store'), [...$payload, 'is_business' => true])
            ->assertCreated();
    }

    public function test_it_rejects_update_that_creates_overlap(): void
    {
        $period = ['available_from' => '2026-01-01', 'available_to' => '2026-12-31'];
        Tariff::factory()->nonBusiness()->pointPoint()->state(['min_weight_grams' => 10, 'max_weight_grams' => 1000, ...$period])->create();
        $heavier = Tariff::factory()->nonBusiness()->pointPoint()->state(['min_weight_grams' => 1010, 'max_weight_grams' => 2000, ...$period])->create();

        $this->putJson(route('api.v1.system.tariffs.update', ['id' => $heavier->id]), ['min_weight_grams' => 900])
            ->assertJsonValidationErrors(['available_from']);

        $this->putJson(route('api.v1.system.tariffs.update', ['id' => $heavier->id]), ['price_cops' => 1234])
            ->assertNoContent();
    }

    public function test_it_deletes_tariff(): void
    {
        $tariff = Tariff::factory()->create();

        $this->deleteJson(route('api.v1.system.tariffs.destroy', ['id' => $tariff->id]))
            ->assertNoContent();

        $this->assertDatabaseMissing('tariffs', ['id' => $tariff->id]);
    }

    public function test_it_returns_not_found_when_deleting_unknown_tariff(): void
    {
        $this->deleteJson(route('api.v1.system.tariffs.destroy', ['id' => 'unknown']))
            ->assertNotFound();
    }

    public function test_user_without_permissions_can_not_manage_tariffs(): void
    {
        Sanctum::actingAs(User::factory()->hrManager()->create());
        $tariff = Tariff::factory()->create();

        $this->getJson(route('api.v1.system.tariffs.index'))->assertForbidden();
        $this->deleteJson(route('api.v1.system.tariffs.destroy', ['id' => $tariff->id]))->assertForbidden();
    }
}
