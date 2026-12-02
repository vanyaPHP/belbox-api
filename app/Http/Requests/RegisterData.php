<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\BelarusianMobilePhone;
use Illuminate\Foundation\Http\FormRequest;

class RegisterData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $specificRules = $this->boolean('is_business_customer')
            ? $this->businessCustomerRules()
            : $this->customerRules();

        return array_merge($this->baseRules(), $specificRules);
    }

    private function baseRules(): array
    {
        return [
            'full_name' => ['required', 'string'],
            'email' => ['required', 'string', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    private function customerRules(): array
    {
        return [
            'phone_number' => ['required', 'unique:customers,phone_number', new BelarusianMobilePhone()],
            'city' => ['required', 'string'],
            'street' => ['required', 'string'],
            'house_number' => ['required', 'integer'],
            'housing_number' => ['nullable', 'integer'],
            'apartment_number' => ['nullable', 'integer'],
        ];
    }

    private function businessCustomerRules(): array
    {
        return [
            'company_name' => ['required', 'string'],
            'upn' => ['required', 'string', 'unique:business_customers,upn'],
            'company_address' => ['required', 'string'],
            'iban' => ['required', 'string', 'unique:business_customers,iban'],
            'contact_phone_number' => [
                'required',
                'string',
                new BelarusianMobilePhone(),
                'unique:business_customers,contact_phone_number'
            ],
        ];
    }
}
