<?php

declare(strict_types=1);

namespace App\Http\Requests\HR;

use App\Enums\Identity\Role;
use App\Models\HR\Employee;
use App\Rules\BelarusianMobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = BelarusianMobilePhone::normalize($this->input('phone_number'));
        if ($phone !== null) {
            $this->merge(['phone_number' => $phone]);
        }
    }

    public function rules(): array
    {
        $employeeId = $this->route('id');

        return [
            'head_id' => [
                'nullable',
                'exists:employees,id',
                Rule::notIn([$employeeId]),
                // A subordinate can't become the head: it would create a cycle in the recursive up/downline queries.
                function (string $attribute, mixed $value, \Closure $fail) use ($employeeId): void {
                    $employee = Employee::query()->find($employeeId);
                    $head = Employee::query()->find($value);
                    if ($employee && $head && $head->isInDownlineOf($employee)) {
                        $fail('The selected head is a subordinate of this employee.')->translate();
                    }
                },
            ],
            'full_name' => ['nullable', 'string', 'max:255'],
            'roles' => ['nullable', 'array', 'min:1'],
            'roles.*' => ['required', 'string', Rule::enum(Role::class)->only(Role::assignableBy($this->user()))],
            'phone_number' => [
                'nullable',
                'string',
                new BelarusianMobilePhone(),
                Rule::unique('employees', 'phone_number')->ignore($employeeId),
            ],
            'personal_email' => ['nullable', 'email', Rule::unique('employees', 'personal_email')->ignore($employeeId)],
            'address' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:28', Rule::unique('employees', 'iban')->ignore($employeeId)],
            'metadata' => ['nullable', 'array'],
            'metadata.location_id' => ['nullable', 'exists:locations,id'],
            'metadata.vehicle_id' => ['nullable', 'exists:vehicles,id'],
        ];
    }
}
