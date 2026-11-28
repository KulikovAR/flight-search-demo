<?php

declare(strict_types=1);

namespace App\Services\Flights\Cache;

use App\Enums\Flights\SearchCacheModeEnum;
use App\Services\Flights\Contracts\FlightSupplier;
use Illuminate\Cache\Repository;
use Illuminate\Container\Attributes\Cache;
use Illuminate\Container\Attributes\Config;

class SupplierCache
{
    public function __construct(
        #[Cache('redis')]
        private readonly Repository $cache,
        private readonly CacheKeyGenerator $keys,
        #[Config('flights.cache.ttl_seconds')]
        private readonly int $ttlSeconds,
        #[Config('flights.cache.max_itineraries')]
        private readonly int $maxItineraries,
    ) {
    }

    public function decorate(FlightSupplier $supplier, SearchCacheModeEnum $mode): FlightSupplier
    {
        return new CachingFlightSupplier($supplier, $this->cache, $this->keys, $mode, $this->ttlSeconds, $this->maxItineraries);
    }
}
