<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\V1\HR;

use App\Enums\HR\EmployeeStatus;
use App\Enums\Identity\Role;
use App\Models\HR\Employee;
use App\Models\System\Location;
use App\Models\System\Vehicle;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCaseWithAuthorizedHrManager;

class EmployeeControllerTest extends TestCaseWithAuthorizedHrManager
{
    public function test_hr_head_see_all_not_fired_employees(): void
    {
        Employee::factory()->count(3)->create();

        $user = User::factory()->hrHead()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.v1.hr.employees.index'));
        $response->assertStatus(200);
        $response->assertJsonCount(4, 'data');
    }

    public function test_hr_head_sees_requested_by_query_string(): void
    {
        Employee::factory()->count(2)
            ->withManager($this->currentHrManager)
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Someone unknown',
            ])
            ->driver([
                'manager_id' => $this->currentHrManager->id,
            ])
            ->create();

        $response = $this->getJson(route('api.v1.hr.employees.index', [
            'search' => 'Someon',
        ]));
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_hr_manager_sees_only_its_own_employees(): void
    {
        Employee::factory()->count(3)
            ->withManager($this->currentHrManager)
            ->create();

        Employee::factory()->count(2)->create();

        $response = $this->getJson(route('api.v1.hr.employees.index'));
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_hr_manager_sees_all_if_flag_passed(): void
    {
        Employee::factory()->count(3)
            ->withManager($this->currentHrManager)
            ->create();

        Employee::factory()->count(2)->create();

        $response = $this->getJson(route('api.v1.hr.employees.index', [
            'show_all' => true,
        ]));
        $response->assertStatus(200);
        $response->assertJsonCount(5, 'data');
    }

    public function test_hr_manager_sees_requested_by_query_string(): void
    {
        Employee::factory()->count(2)
            ->withManager($this->currentHrManager)
            ->create();

        User::factory()
            ->state([
                'full_name' => 'Someone unknown',
            ])
            ->driver([
                'manager_id' => $this->currentHrManager->id,
            ])
            ->create();

        $response = $this->getJson(route('api.v1.hr.employees.index', [
            'search' => 'Someon',
        ]));
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_upline_user_sees_only_his_downline_employees(): void
    {
        $driverWithDownline = User::factory()->driver()->create();

        Employee::factory()->count(3)
            ->withHead($driverWithDownline->employee)
            ->create();

        Employee::factory()->count(2)->create();

        Sanctum::actingAs($driverWithDownline);
        $response = $this->getJson(route('api.v1.hr.employees.index'));
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_upline_sees_nested_downline_but_can_not_edit_it(): void
    {
        $upline = User::factory()->driver()->create();
        $middle = Employee::factory()->withHead($upline->employee)->create();
        $nested = Employee::factory()->withHead($middle)->create();
        Employee::factory()->withHead($nested)->create(['status' => EmployeeStatus::Pending]);

        Sanctum::actingAs($upline);

        $this->getJson(route('api.v1.hr.employees.index'))
            ->assertOk()
            ->assertJsonCount(2, 'data');
        $this->getJson(route('api.v1.hr.employees.show', ['id' => $nested->id]))
            ->assertOk();
        $this->putJson(route('api.v1.hr.employees.update', ['id' => $nested->id]), ['address' => 'Minsk, Nemiga 7'])
            ->assertForbidden();
    }

    public function test_employee_can_not_view_its_upline(): void
    {
        $upline = User::factory()->driver()->create();
        $downline = User::factory()->driver(['head_id' => $upline->employee->id])->create();

        Sanctum::actingAs($downline);

        $this->getJson(route('api.v1.hr.employees.show', ['id' => $upline->employee->id]))
            ->assertForbidden();
    }

    public function test_system_admin_sees_own_profile_and_empty_team(): void
    {
        $user = User::factory()->systemAdmin()->create();
        Sanctum::actingAs($user);

        $this->getJson(route('api.v1.hr.employees.index'))
            ->assertOk()
            ->assertJsonCount(0, 'data');
        $this->getJson(route('api.v1.hr.employees.show', ['id' => $user->employee->id]))
            ->assertOk();
    }

    public function test_it_rejects_subordinate_as_head(): void
    {
        $employee = User::factory()
            ->driver(['manager_id' => $this->currentHrManager->id])
            ->create()
            ->employee;
        $subordinate = Employee::factory()->withHead($employee)->create();

        $this->putJson(route('api.v1.hr.employees.update', ['id' => $employee->id]), [
            'head_id' => $subordinate->id,
        ])->assertJsonValidationErrors(['head_id']);
    }

    public function test_upline_gets_direct_subordinates_with_counts(): void
    {
        $upline = User::factory()->driver()->create();
        $middle = Employee::factory()->withHead($upline->employee)->create();
        Employee::factory()->withHead($upline->employee)->create(['status' => EmployeeStatus::Pending]);
        Employee::factory()->count(2)->withHead($middle)->create();

        Sanctum::actingAs($upline);

        $this->getJson(route('api.v1.hr.employees.subordinates', ['id' => $upline->employee->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $middle->id)
            ->assertJsonPath('data.0.subordinates_count', 2);

        $this->getJson(route('api.v1.hr.employees.subordinates', ['id' => $middle->id]))
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_employee_can_not_see_subordinates_outside_its_downline(): void
    {
        $upline = User::factory()->driver()->create();
        $downline = User::factory()->driver(['head_id' => $upline->employee->id])->create();

        Sanctum::actingAs($downline);

        $this->getJson(route('api.v1.hr.employees.subordinates', ['id' => $upline->employee->id]))
            ->assertForbidden();
    }

    public function test_it_shows_profile_to_its_owner(): void
    {
        $user = User::factory()->driver()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.v1.hr.employees.show', [
            'id' => $user->employee->id,
        ]));
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $user->employee->id,
            'full_name' => $user->full_name,
            'email' => $user->email,
        ]);
    }

    public function test_it_creates_employee(): void
    {
        $data = [
            'full_name' => 'Example Driver',
            'email' => 'test_driver@example.com',
            'password' => 'password',
            'roles' => ['driver'],
            'start_date' => now()->addDays(2)->format('Y-m-d'),
            'phone_number' => '+375441233222',
            'personal_email' => 'personal_email@example.com',
            'birth_date' => now()->subYears(25)->format('Y-m-d'),
            'address' => 'Minsk, Nemiga 3',
            'iban' => 'BY01ALFA33344445555577777787',
        ];

        $response = $this->postJson(route('api.v1.hr.employees.store'), $data);
        $response->assertStatus(201);
        $response->assertJson([
            'user' => [
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'roles' => $data['roles'],
            ],
            'status' => EmployeeStatus::Pending->value,
            'start_date' => $data['start_date'],
            'personal_email' => $data['personal_email'],
            'birth_date' => $data['birth_date'],
            'address' => $data['address'],
            'iban' => $data['iban'],
        ]);
    }

    public function test_it_updates_employee(): void
    {
        $employee = User::factory()
            ->driver(['manager_id' => $this->currentHrManager->id])
            ->create()
            ->employee;

        $headEmployee = User::factory()
            ->driver()
            ->create()
            ->employee;

        $response = $this->putJson(route('api.v1.hr.employees.update', [
            'id' => $employee->id,
        ]), [
            'full_name' => 'John Ivanovich',
            'head_id' => $headEmployee->id,
            'roles' => ['driver'],
            'personal_email' => 'new_example_email@example.test',
            'address' => 'Minsk, Nemiga 4',
        ]);
        $response->assertNoContent();
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'head_id' => $headEmployee->id,
            'personal_email' => 'new_example_email@example.test',
            'address' => 'Minsk, Nemiga 4',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $employee->user->id,
            'full_name' => 'John Ivanovich',
        ]);
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $employee->user->id,
            'role' => Role::Driver,
        ]);
    }

    public function test_hr_manager_can_not_grant_super_admin_role(): void
    {
        $response = $this->postJson(route('api.v1.hr.employees.store'), [
            'full_name' => 'Sneaky Admin',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'roles' => [Role::SuperAdmin->value],
            'start_date' => now()->format('Y-m-d'),
            'phone_number' => '+375291112233',
            'personal_email' => 'sneaky_personal@example.com',
            'birth_date' => now()->subYears(30)->format('Y-m-d'),
            'address' => 'Minsk, Nemiga 5',
            'iban' => 'BY01ALFA33344445555577777788',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['roles.0']);
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }

    public function test_it_updates_employee_metadata_and_keeps_own_personal_email(): void
    {
        $employee = User::factory()
            ->driver(['manager_id' => $this->currentHrManager->id])
            ->create()
            ->employee;
        $location = Location::factory()->create();
        $vehicle = Vehicle::factory()->create();

        $response = $this->putJson(route('api.v1.hr.employees.update', [
            'id' => $employee->id,
        ]), [
            'personal_email' => $employee->personal_email,
            'metadata' => [
                'location_id' => $location->id,
                'vehicle_id' => $vehicle->id,
            ],
        ]);

        $response->assertNoContent();
        $this->assertSame(
            ['location_id' => $location->id, 'vehicle_id' => $vehicle->id],
            $employee->fresh()->metadata,
        );

        $this->putJson(route('api.v1.hr.employees.update', ['id' => $employee->id]), [
            'metadata' => ['vehicle_id' => null],
        ])->assertNoContent();
        $this->assertSame(
            ['location_id' => $location->id, 'vehicle_id' => null],
            $employee->fresh()->metadata,
        );
    }

    public function test_it_stores_phone_in_canonical_format_and_detects_duplicates(): void
    {
        $data = [
            'full_name' => 'Phone Format',
            'email' => 'phone_format@example.com',
            'password' => 'password',
            'roles' => ['driver'],
            'start_date' => now()->format('Y-m-d'),
            'phone_number' => '8 (029) 111-22-44',
            'personal_email' => 'phone_format_personal@example.com',
            'birth_date' => now()->subYears(30)->format('Y-m-d'),
            'address' => 'Minsk, Nemiga 6',
            'iban' => 'BY01ALFA33344445555577777711',
        ];

        $this->postJson(route('api.v1.hr.employees.store'), $data)
            ->assertCreated()
            ->assertJsonFragment(['phone_number' => '+375291112244']);

        $this->postJson(route('api.v1.hr.employees.store'), [
            ...$data,
            'email' => 'phone_format_2@example.com',
            'personal_email' => 'phone_format_personal_2@example.com',
            'iban' => 'BY01ALFA33344445555577777712',
            'phone_number' => '+375 29 111 22 44',
        ])->assertJsonValidationErrors(['phone_number']);
    }

    public function test_it_fires_employee(): void
    {
        $this->freezeTime();

        $employee = Employee::factory()
            ->withManager($this->currentHrManager)
            ->create();

        $response = $this->postJson(route('api.v1.hr.employees.fire', [
            'id' => $employee->id,
        ]));
        $response->assertNoContent();
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'status' => EmployeeStatus::Fired,
            'end_date' => now(),
            'deleted_at' => now(),
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $employee->user_id,
            'deleted_at' => now(),
        ]);
    }
}
