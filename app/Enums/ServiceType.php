<?php

declare(strict_types=1);

namespace App\Enums;

use App\Rules\ValidServiceMetadata;
use Illuminate\Validation\Rule;

enum ServiceType: string
{
    case Shipment = 'shipment';
    case CashOnDelivery = 'cash_on_delivery';
    case DeclaredValue = 'declared_value';
    case Inventory = 'inventory';
    case Fragility = 'fragility';
    case CompletenessCheck = 'completeness_check';
    case Oversized = 'oversized';
    case OverStorage = 'over_storage';

    public static function additional(): array
    {
        return [
            self::CashOnDelivery,
            self::DeclaredValue,
            self::Inventory,
            self::Fragility,
            self::CompletenessCheck,
            self::Oversized,
        ];
    }

    public function getMetadataRules(): array
    {
        return match ($this) {
            self::CashOnDelivery, self::DeclaredValue => [
                'amount_cops' => ['required', 'integer', 'min:1'],
            ],
            self::Inventory => [
                'items' => ['required', 'array', 'min:1'],
                'items.*.name' => ['required', 'string'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
                'items.*.price_cops' => ['required', 'integer', 'min:0'],
            ],
            default => [],
        };
    }

    public static function basicValidationRules(): array
    {
        return [
            'services' => ['nullable', 'array', new ValidServiceMetadata()],
            'services.*.type' => [
                'required',
                'distinct',
                Rule::in(array_column(self::additional(), 'value')),
            ],
            'services.*.metadata' => ['sometimes', 'array'],
        ];
    }
}
