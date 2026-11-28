<?php

declare(strict_types=1);

use App\Enums\Flights\SupplierEnum;

return [
    'fallback_supplier' => SupplierEnum::TravelPayouts,

    'page_size' => (int) env('FLIGHTS_PAGE_SIZE', 200),

    'cache' => [
        'ttl_seconds' => (int) env('FLIGHTS_CACHE_TTL', 1800),
        'max_itineraries' => (int) env('FLIGHTS_CACHE_MAX_ITINERARIES', 2000),
    ],
];
