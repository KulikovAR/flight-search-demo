<?php

declare(strict_types=1);

namespace App\Enums\Flights;

enum SupplierEnum: string
{
    case TravelPayouts = 'travel_payouts';
    case PortBilet = 'port_bilet';
    case AviaCenter = 'avia_center';
}
