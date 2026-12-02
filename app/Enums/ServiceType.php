<?php

declare(strict_types=1);

namespace App\Enums;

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
}
