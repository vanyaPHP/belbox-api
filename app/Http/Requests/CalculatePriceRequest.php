<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\DeliveryType;
use App\Enums\ServiceType;
use App\Rules\RequiresOversizedServiceForHugeParcels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CalculatePriceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_business' => ['required', 'boolean'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'length_sm' => ['required', 'integer', 'min:1'],
            'width_sm' => ['required', 'integer', 'min:1'],
            'height_sm' => ['required', 'integer', 'min:1'],
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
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
