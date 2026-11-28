<?php

declare(strict_types=1);

namespace App\Services\Flights\Cache;

use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Data\FlightSearchQuery;

class CacheKeyGenerator
{
    private const PREFIX = 'flights:v1';

    public function generate(FlightSearchQuery $query, SupplierEnum $supplier): string
    {
        $passengers = $query->passengers;
        ksort($passengers);

        return self::PREFIX . ':' . md5(implode('|', [
            strtoupper($query->from),
            strtoupper($query->to),
            $query->dateFrom,
            $query->dateBack ?? '',
            $supplier->value,
            $query->cabinClass?->value ?? 'any',
            json_encode($passengers),
        ]));
    }
}
