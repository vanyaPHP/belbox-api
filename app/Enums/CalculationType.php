<?php

declare(strict_types=1);

namespace App\Enums;

enum CalculationType: string
{
    case PercentageFromBaseTariff = 'percentage_from_base_tariff';
    case PercentageFromFullTariff = 'percentage_from_full_tariff';
    case PercentageFromDeclaredValue = 'percentage_from_declared_value';
    case PercentageFromCashOnDeliveryValue = 'percentage_from_cash_on_delivery_value';
    case Fixed = 'fixed';

}
