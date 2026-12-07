<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\DeliveryType;
use App\Enums\Identity\Role;
use App\Enums\PayerType;
use App\Enums\ServiceType;
use App\Rules\BelarusianMobilePhone;
use App\Rules\RequiresOversizedServiceForHugeParcels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateParcelData extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isBusinessCustomer = auth()->user()->hasRole(Role::BusinessCustomer->value);

        return [
            'receiver_full_name' => ['required', 'string'],
            'receiver_phone_number' => ['required', 'string', new BelarusianMobilePhone()],
            'receiver_email' => ['required', 'email'],

            'weight_grams' => ['required', 'integer'],
            'length_sm' => ['required', 'integer'],
            'width_sm' => ['required', 'integer'],
            'height_sm' => ['required', 'integer'],

            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'start_location_id' => ['required', 'exists:locations,id'],
            'finish_location_id' => [
                'nullable',
                'exists:locations,id',
                Rule::requiredIf(fn () => $this->input('delivery_type') === DeliveryType::PointPoint->value)
            ],
            'city' => [
                'nullable',
                'string',
                Rule::requiredIf($this->input('delivery_type') === DeliveryType::PointDoor->value),
            ],
            'street' => [
                'nullable',
                'string',
                Rule::requiredIf($this->input('delivery_type') === DeliveryType::PointDoor->value),
            ],
            'house_number' => [
                'nullable',
                'integer',
                Rule::requiredIf($this->input('delivery_type') === DeliveryType::PointDoor->value),
            ],
            'housing_number' => ['sometimes', 'integer'],
            'apartment_number' => ['sometimes', 'string'],

            'shipment_payer' => [
                'required',
                $isBusinessCustomer
                    ? Rule::in([PayerType::Sender->value, PayerType::Receiver->value])
                    : Rule::in([PayerType::Sender->value]),
            ],
            'cash_on_delivery_payer' => ['required', Rule::enum(PayerType::class)],
            ...ServiceType::basicValidationRules(),
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['length_sm', 'width_sm', 'height_sm'])) {
                    return;
                }

                if (is_string(RequiresOversizedServiceForHugeParcels::validate(
                    $this->integer('length_sm'),
                    $this->integer('width_sm'),
                    $this->integer('height_sm'),
                    $this->input('services') ?? [],
                ))) {
                    $validator->errors()->add(
                        'services',
                        'The oversized service is required for huge parcels.'
                    );
                }
            }
        ];
    }
}
