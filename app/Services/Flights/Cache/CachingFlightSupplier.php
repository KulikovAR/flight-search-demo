<?php

declare(strict_types=1);

namespace App\Services\Flights\Cache;

use App\Enums\Flights\SearchCacheModeEnum;
use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Contracts\FlightSupplier;
use App\Services\Flights\Data\FlightSearchDataset;
use App\Services\Flights\Data\FlightSearchQuery;
use Illuminate\Cache\Repository;

final readonly class CachingFlightSupplier implements FlightSupplier
{
    private const LOCK_SECONDS = 30;

    public function __construct(
        private FlightSupplier $supplier,
        private Repository $cache,
        private CacheKeyGenerator $keys,
        private SearchCacheModeEnum $mode,
        private int $ttlSeconds,
        private int $maxItineraries,
    ) {
    }

    public function name(): SupplierEnum
    {
        return $this->supplier->name();
    }

    public function search(FlightSearchQuery $query): FlightSearchDataset
    {
        $key = $this->keys->generate($query, $this->name()) . $this->mode->keySuffix();

        if ($this->mode->flushesBeforeRead()) {
            $this->cache->forget($key);
        }

        return $this->cache->get($key) ?? $this->cache->lock("{$key}:lock", self::LOCK_SECONDS)->block(
            self::LOCK_SECONDS,
            fn(): FlightSearchDataset => $this->cache->get($key) ?? $this->fetch($query, $key),
        );
    }

    private function fetch(FlightSearchQuery $query, string $key): FlightSearchDataset
    {
        $dataset = $this->supplier->search($query)->cheapest($this->maxItineraries);

        if ($dataset->isCacheable()) {
            $this->cache->put($key, $dataset, $this->ttlSeconds);
        }

        return $dataset;
    }
}
