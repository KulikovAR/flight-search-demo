<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\FlightsFetched;
use App\Models\Airlines;
use App\Services\Flights\Data\Airline;

class SyncAirlines
{
    public function handle(FlightsFetched $event): void
    {
        Airlines::upsert(
            array_map(static fn(Airline $airline): array => ['code' => $airline->code, 'name' => $airline->name], array_values($event->dataset->airlines)),
            uniqueBy: ['code'],
            update: ['name'],
        );
    }
}
