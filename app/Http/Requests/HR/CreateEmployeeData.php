<?php

declare(strict_types=1);

namespace App\Http\Requests\HR;

use App\Enums\Identity\Role;
use App\Rules\BelarusianMobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateEmployeeData extends FormRequest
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
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', Rule::enum(Role::class)->only(Role::assignableBy($this->user()))],
            'start_date' => ['required', 'date', 'date_format:Y-m-d'],
            'phone_number' => ['required', 'string', new BelarusianMobilePhone(), 'unique:employees,phone_number'],
            'personal_email' => ['required', 'email', 'unique:employees,personal_email'],
            'birth_date' => ['required', 'date', 'date_format:Y-m-d', 'before:today'],
            'address' => ['required', 'string', 'max:255'],
            'iban' => ['required', 'string', 'max:28', 'unique:employees,iban'],
        ];
    }
}
