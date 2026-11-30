<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\V1\System;

use App\Models\System\PackageTariff;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class PackageTariffControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    public function test_it_shows_package_tariffs_list(): void
    {
        PackageTariff::factory()->count(5)->create();

        $response = $this->getJson(route('api.v1.system.package-tariffs.index'));

        $response->assertOk();
        $response->assertJsonCount(5, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'is_business',
                'name',
                'subtitle',
                'price_cops',
                'available_from',
                'available_to',
                'created_at',
                'updated_at',
            ]],
        ]);
    }

    public function test_it_filters_list_by_business_flag(): void
    {
        PackageTariff::factory()->count(2)->business()->create();
        PackageTariff::factory()->count(3)->nonBusiness()->create();

        $this->getJson(route('api.v1.system.package-tariffs.index', ['is_business' => 1]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson(route('api.v1.system.package-tariffs.index', ['is_business' => 0]))
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_it_searches_by_name_and_subtitle_case_insensitively(): void
    {
        PackageTariff::factory()->state(['name' => 'Большая коробка', 'subtitle' => 'S (до 2 кг)'])->create();
        PackageTariff::factory()->state(['name' => 'Пакет', 'subtitle' => 'размер средний'])->create();
        PackageTariff::factory()->state(['name' => 'Конверт', 'subtitle' => 'А4'])->create();

        $this->getJson(route('api.v1.system.package-tariffs.index', ['search' => 'КОРОБ']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Большая коробка');

        $this->getJson(route('api.v1.system.package-tariffs.index', ['search' => 'СРЕДН']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Пакет');
    }

    public function test_it_filters_list_by_active_date(): void
    {
        PackageTariff::factory()->state(['available_from' => '2026-01-01', 'available_to' => '2026-06-30'])->create();
        PackageTariff::factory()->state(['available_from' => '2026-07-01', 'available_to' => '2026-12-31'])->create();

        $this->getJson(route('api.v1.system.package-tariffs.index', ['active_on' => '2026-08-01']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.available_from', '2026-07-01');
    }

    public function test_it_shows_package_tariff_details(): void
    {
        $packageTariff = PackageTariff::factory()->create();

        $this->getJson(route('api.v1.system.package-tariffs.show', ['id' => $packageTariff->id]))
            ->assertOk()
            ->assertJson([
                'id' => $packageTariff->id,
                'name' => $packageTariff->name,
                'subtitle' => $packageTariff->subtitle,
                'price_cops' => $packageTariff->price_cops,
            ]);
    }

    public function test_it_returns_not_found_for_unknown_package_tariff(): void
    {
        $this->getJson(route('api.v1.system.package-tariffs.show', ['id' => 'unknown']))
            ->assertNotFound();
    }

    public function test_it_creates_package_tariff(): void
    {
        $data = [
            'is_business' => false,
            'name' => 'Коробка',
            'subtitle' => 'M (до 10 кг)',
            'price_cops' => 250,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ];

        $this->postJson(route('api.v1.system.package-tariffs.store'), $data)
            ->assertCreated()
            ->assertJson($data);

        $this->assertDatabaseHas('package_tariffs', ['name' => 'Коробка', 'subtitle' => 'M (до 10 кг)']);
    }

    public function test_it_rejects_overlapping_package_tariff(): void
    {
        PackageTariff::factory()->nonBusiness()->state([
            'name' => 'Коробка',
            'subtitle' => 'S',
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->create();

        $payload = [
            'is_business' => false,
            'name' => 'Коробка',
            'subtitle' => 'S',
            'price_cops' => 100,
            'available_from' => '2026-12-31',
            'available_to' => '2027-12-31',
        ];

        $this->postJson(route('api.v1.system.package-tariffs.store'), $payload)
            ->assertJsonValidationErrors(['available_from']);

        $this->postJson(route('api.v1.system.package-tariffs.store'), [...$payload, 'is_business' => true])
            ->assertCreated();

        $this->postJson(route('api.v1.system.package-tariffs.store'), [...$payload, 'available_from' => '2027-01-01'])
            ->assertCreated();
    }

    public function test_it_updates_package_tariff(): void
    {
        $packageTariff = PackageTariff::factory()->create();

        $this->putJson(route('api.v1.system.package-tariffs.update', ['id' => $packageTariff->id]), [
            'price_cops' => 999,
            'subtitle' => 'Новый вариант',
        ])->assertNoContent();

        $this->assertDatabaseHas('package_tariffs', [
            'id' => $packageTariff->id,
            'price_cops' => 999,
            'subtitle' => 'Новый вариант',
        ]);
    }

    public function test_it_rejects_update_that_overlaps_another_package_tariff(): void
    {
        $period = ['available_from' => '2026-01-01', 'available_to' => '2026-12-31'];
        PackageTariff::factory()->nonBusiness()->state(['name' => 'Коробка', 'subtitle' => 'S', ...$period])->create();
        $other = PackageTariff::factory()->nonBusiness()->state(['name' => 'Пакет', 'subtitle' => 'S', ...$period])->create();

        $this->putJson(route('api.v1.system.package-tariffs.update', ['id' => $other->id]), [
            'name' => 'Коробка',
        ])->assertJsonValidationErrors(['available_from']);

        $this->putJson(route('api.v1.system.package-tariffs.update', ['id' => $other->id]), [
            'price_cops' => 555,
        ])->assertNoContent();
    }

    public function test_it_validates_period_against_stored_values(): void
    {
        $packageTariff = PackageTariff::factory()->state([
            'available_from' => '2026-01-01',
            'available_to' => '2026-06-30',
        ])->create();

        $this->putJson(route('api.v1.system.package-tariffs.update', ['id' => $packageTariff->id]), [
            'available_to' => '2026-12-31',
        ])->assertNoContent();

        $this->putJson(route('api.v1.system.package-tariffs.update', ['id' => $packageTariff->id]), [
            'available_from' => '2027-01-15',
        ])->assertJsonValidationErrors(['available_from']);
    }

    public function test_it_deletes_package_tariff(): void
    {
        $packageTariff = PackageTariff::factory()->create();

        $this->deleteJson(route('api.v1.system.package-tariffs.destroy', ['id' => $packageTariff->id]))
            ->assertNoContent();

        $this->assertDatabaseMissing('package_tariffs', ['id' => $packageTariff->id]);
    }

    public function test_user_without_permissions_can_not_manage_package_tariffs(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());

        $this->getJson(route('api.v1.system.package-tariffs.index'))->assertForbidden();
        $this->postJson(route('api.v1.system.package-tariffs.store'), [])->assertForbidden();
    }
}
