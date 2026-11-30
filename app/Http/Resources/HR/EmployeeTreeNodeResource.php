<?php

declare(strict_types=1);

namespace App\Http\Resources\HR;

use App\Models\Identity\UserRole;
use App\Models\HR\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Employee
 */
class EmployeeTreeNodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->user->full_name,
            'email' => $this->user->email,
            'roles' => $this->user->roles->map(fn (UserRole $role) => $role->role->value)->toArray(),
            'status' => $this->status->value,
            'start_date' => $this->start_date->format('Y-m-d'),
            'subordinates_count' => $this->whenCounted('headedEmployees'),
        ];
    }
}
