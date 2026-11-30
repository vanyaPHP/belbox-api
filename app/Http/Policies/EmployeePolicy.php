<?php

declare(strict_types=1);

namespace App\Http\Policies;

use App\Enums\Identity\Role;
use App\Models\HR\Employee;

final readonly class EmployeePolicy
{
    public static function canView(Employee $employee): bool
    {
        $currentEmployee = auth()->user()->employee;

        return auth()->user()->hasRoles([Role::SuperAdmin->value, Role::HrHead->value])
            || $employee->user_id === auth()->user()->id
            || ($currentEmployee && $employee->manager_id === $currentEmployee->id)
            || ($currentEmployee && $employee->isInDownlineOf($currentEmployee));
    }

    // Org-tree access: the employee's subordinates are only exposed to someone above them in the head chain.
    public static function canViewSubordinates(Employee $employee): bool
    {
        $currentEmployee = auth()->user()->employee;

        return auth()->user()->hasRoles([Role::SuperAdmin->value, Role::HrHead->value])
            || ($currentEmployee && $employee->id === $currentEmployee->id)
            || ($currentEmployee && $employee->isInDownlineOf($currentEmployee));
    }

    public static function canWrite(?Employee $employee = null): bool
    {
        if (! $employee) {
            return auth()->user()->hasRoles([
                Role::SuperAdmin->value,
                Role::HrHead->value,
                Role::HrManager->value
            ]);
        }

        return auth()->user()->hasRoles([Role::SuperAdmin->value, Role::HrHead->value])
            || ($employee->manager_id !== null && $employee->manager_id === auth()->user()->employee?->id);
    }
}
