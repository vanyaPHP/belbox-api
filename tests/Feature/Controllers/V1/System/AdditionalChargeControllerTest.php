<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\V1\System;

use App\Enums\CalculationType;
use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Models\System\AdditionalCharge;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedSystemAdmin;

class AdditionalChargeControllerTest extends TestCaseWithAuthorizedSystemAdmin
{
    public function test_it_shows_additional_charges_list(): void
    {
        AdditionalCharge::factory()->count(4)->create();

        $response = $this->getJson(route('api.v1.system.additional-charges.index'));

        $response->assertOk();
        $response->assertJsonCount(4, 'data');
        $response->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'is_business',
                'service_type',
                'name',
                'calculation_type',
                'delivery_type',
                'percentage_value',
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
        AdditionalCharge::factory()->count(2)->business()->create();
        AdditionalCharge::factory()->count(3)->nonBusiness()->create();

        $this->getJson(route('api.v1.system.additional-charges.index', ['is_business' => 1]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson(route('api.v1.system.additional-charges.index', ['is_business' => 0]))
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_it_filters_list_by_calculation_and_delivery_type(): void
    {
        AdditionalCharge::factory()->count(2)->fixed()->pointDoor()->create(['percentage_value' => null, 'price_cops' => 100]);
        AdditionalCharge::factory()->count(3)->percentageFromBaseTariff()->pointPoint()->create(['percentage_value' => 50, 'price_cops' => null]);

        $this->getJson(route('api.v1.system.additional-charges.index', [
            'calculation_type' => CalculationType::Fixed->value,
        ]))->assertOk()->assertJsonCount(2, 'data');

        $this->getJson(route('api.v1.system.additional-charges.index', [
            'delivery_type' => DeliveryType::PointPoint->value,
        ]))->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_it_filters_list_by_service_type(): void
    {
        AdditionalCharge::factory()->count(3)->create(['service_type' => ServiceType::OverStorage]);
        AdditionalCharge::factory()->count(2)->create(['service_type' => ServiceType::Inventory]);

        $this->getJson(route('api.v1.system.additional-charges.index', [
            'service_type' => ServiceType::Inventory->value,
        ]))->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_it_searches_by_name_case_insensitively(): void
    {
        AdditionalCharge::factory()->state(['name' => 'За объявленную ценность'])->create();
        AdditionalCharge::factory()->state(['name' => 'Хрупкое'])->create();

        $this->getJson(route('api.v1.system.additional-charges.index', ['search' => 'ОБЪЯВЛ']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'За объявленную ценность');
    }

    public function test_it_filters_list_by_active_date(): void
    {
        AdditionalCharge::factory()->state(['available_from' => '2026-01-01', 'available_to' => '2026-06-30'])->create();
        AdditionalCharge::factory()->state(['available_from' => '2026-07-01', 'available_to' => '2026-12-31'])->create();

        $this->getJson(route('api.v1.system.additional-charges.index', ['active_on' => '2026-06-30']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.available_to', '2026-06-30');
    }

    public function test_it_shows_additional_charge_details(): void
    {
        $charge = AdditionalCharge::factory()->fixed()->create(['percentage_value' => null, 'price_cops' => 240]);

        $this->getJson(route('api.v1.system.additional-charges.show', ['id' => $charge->id]))
            ->assertOk()
            ->assertJson([
                'id' => $charge->id,
                'name' => $charge->name,
                'calculation_type' => CalculationType::Fixed->value,
                'percentage_value' => null,
                'price_cops' => 240,
            ]);
    }

    public function test_it_returns_not_found_for_unknown_additional_charge(): void
    {
        $this->getJson(route('api.v1.system.additional-charges.show', ['id' => 'unknown']))
            ->assertNotFound();
    }

    public function test_it_creates_percentage_charge(): void
    {
        $data = [
            'is_business' => false,
            'service_type' => ServiceType::DeclaredValue->value,
            'name' => 'За объявленную ценность',
            'calculation_type' => CalculationType::PercentageFromDeclaredValue->value,
            'delivery_type' => null,
            'percentage_value' => 15,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ];

        $this->postJson(route('api.v1.system.additional-charges.store'), $data)
            ->assertCreated()
            ->assertJson([...$data, 'price_cops' => null]);
    }

    public function test_it_creates_fixed_charge(): void
    {
        $this->postJson(route('api.v1.system.additional-charges.store'), [
            'is_business' => true,
            'service_type' => ServiceType::Inventory,
            'name' => 'Опись вложения',
            'calculation_type' => CalculationType::Fixed->value,
            'delivery_type' => DeliveryType::PointDoor->value,
            'price_cops' => 150,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->assertCreated()->assertJson(['price_cops' => 150, 'percentage_value' => null]);
    }

    public function test_it_requires_value_matching_calculation_type_on_create(): void
    {
        $this->postJson(route('api.v1.system.additional-charges.store'), [
            'is_business' => true,
            'service_type' => ServiceType::Inventory->value,
            'name' => 'Опись вложения',
            'calculation_type' => CalculationType::Fixed->value,
            'percentage_value' => 10,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->assertJsonValidationErrors(['price_cops', 'percentage_value']);

        $this->postJson(route('api.v1.system.additional-charges.store'), [
            'is_business' => true,
            'service_type' => ServiceType::Fragility->value,
            'name' => 'Хрупкое',
            'calculation_type' => CalculationType::PercentageFromBaseTariff->value,
            'price_cops' => 100,
            'percentage_value' => 1001,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->assertJsonValidationErrors(['price_cops', 'percentage_value']);
    }

    public function test_it_switches_calculation_type_and_clears_other_value(): void
    {
        $charge = AdditionalCharge::factory()->fixed()->create(['percentage_value' => null, 'price_cops' => 240]);

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $charge->id]), [
            'calculation_type' => CalculationType::PercentageFromFullTariff->value,
            'percentage_value' => 25,
        ])->assertNoContent();

        $this->assertDatabaseHas('additional_charges', [
            'id' => $charge->id,
            'calculation_type' => CalculationType::PercentageFromFullTariff->value,
            'percentage_value' => 25,
            'price_cops' => null,
        ]);
    }

    public function test_it_requires_value_when_switching_calculation_type(): void
    {
        $charge = AdditionalCharge::factory()->fixed()->create(['percentage_value' => null, 'price_cops' => 240]);

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $charge->id]), [
            'calculation_type' => CalculationType::PercentageFromBaseTariff->value,
        ])->assertJsonValidationErrors(['percentage_value']);
    }

    public function test_it_prohibits_value_not_matching_stored_calculation_type(): void
    {
        $charge = AdditionalCharge::factory()->fixed()->create(['percentage_value' => null, 'price_cops' => 240]);

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $charge->id]), [
            'percentage_value' => 10,
        ])->assertJsonValidationErrors(['percentage_value']);

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $charge->id]), [
            'price_cops' => 300,
            'name' => 'Новое название',
        ])->assertNoContent();

        $this->assertDatabaseHas('additional_charges', [
            'id' => $charge->id,
            'price_cops' => 300,
            'name' => 'Новое название',
        ]);
    }

    public function test_it_validates_period_against_stored_values(): void
    {
        $charge = AdditionalCharge::factory()->state([
            'available_from' => '2026-01-01',
            'available_to' => '2026-06-30',
        ])->create();

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $charge->id]), [
            'available_to' => '2025-12-01',
        ])->assertJsonValidationErrors(['available_to']);
    }

    public function test_it_rejects_overlapping_charge(): void
    {
        AdditionalCharge::factory()->nonBusiness()->fixed()->state([
            'name' => 'Громоздкая посылка',
            'delivery_type' => DeliveryType::PointPoint,
            'service_type' => ServiceType::Oversized,
            'percentage_value' => null,
            'price_cops' => 240,
            'available_from' => '2026-01-01',
            'available_to' => '2026-12-31',
        ])->create();

        $payload = [
            'is_business' => false,
            'name' => 'Громоздкая посылка',
            'service_type' => ServiceType::Oversized,
            'calculation_type' => CalculationType::Fixed->value,
            'delivery_type' => DeliveryType::PointPoint->value,
            'price_cops' => 300,
            'available_from' => '2026-12-01',
            'available_to' => '2027-12-31',
        ];

        $this->postJson(route('api.v1.system.additional-charges.store'), $payload)
            ->assertJsonValidationErrors(['available_from']);

        // No delivery type means "any", so it competes with the point_point charge.
        $this->postJson(route('api.v1.system.additional-charges.store'), [...$payload, 'delivery_type' => null])
            ->assertJsonValidationErrors(['available_from']);

        $this->postJson(route('api.v1.system.additional-charges.store'), [...$payload, 'delivery_type' => DeliveryType::PointDoor->value])
            ->assertCreated();
        $this->postJson(route('api.v1.system.additional-charges.store'), [...$payload, 'available_from' => '2027-01-01'])
            ->assertCreated();
    }

    public function test_it_rejects_update_that_creates_overlap(): void
    {
        $period = ['available_from' => '2026-01-01', 'available_to' => '2026-12-31'];
        AdditionalCharge::factory()->nonBusiness()->state([
            'name' => 'Хрупкое',
            'delivery_type' => null,
            'service_type' => ServiceType::Fragility->value,
            ...$period
        ])->create();
        $other = AdditionalCharge::factory()->nonBusiness()->state([
            'name' => 'Опись',
            'delivery_type' => null,
            'service_type' => ServiceType::Fragility->value,
            ...$period
        ])->create();

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $other->id]), ['name' => 'Хрупкое'])
            ->assertJsonValidationErrors(['available_from']);

        $this->putJson(route('api.v1.system.additional-charges.update', ['id' => $other->id]), ['name' => 'Опись вложения'])
            ->assertNoContent();
    }

    public function test_it_deletes_additional_charge(): void
    {
        $charge = AdditionalCharge::factory()->create();

        $this->deleteJson(route('api.v1.system.additional-charges.destroy', ['id' => $charge->id]))
            ->assertNoContent();

        $this->assertDatabaseMissing('additional_charges', ['id' => $charge->id]);
    }

    public function test_user_without_permissions_can_not_manage_additional_charges(): void
    {
        Sanctum::actingAs(User::factory()->hrHead()->create());

        $this->getJson(route('api.v1.system.additional-charges.index'))->assertForbidden();
    }
}
