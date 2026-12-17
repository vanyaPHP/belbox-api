<?php

declare(strict_types=1);

namespace App\Http\Requests\PostalPoint;

use App\Enums\PayerType;
use App\Enums\ServiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PayParcelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payer_type' => ['required', Rule::enum(PayerType::class)],
            'services' => ['array', 'min:1'],
            'service.*.type' => ['required', Rule::enum(ServiceType::class)],
            'service.*.amount_cops' => ['required', 'integer'],
        ];
    }
}
