<?php

declare(strict_types=1);

namespace App\Enums\Routing;

enum RoutingListStopItemAction: string
{
    case Shipment = 'shipment';
    case Acceptance = 'acceptance';
}
