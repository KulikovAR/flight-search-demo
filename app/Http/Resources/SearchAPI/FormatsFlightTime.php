<?php

declare(strict_types=1);

namespace App\Http\Resources\SearchAPI;

use Carbon\CarbonImmutable;

trait FormatsFlightTime
{
    /**
     * @return array<string, int|string>
     */
    private function flightTime(string $prefix, CarbonImmutable $time): array
    {
        $local = $time->setTimezone(config('app.timezone'));

        return [
            "{$prefix}_timestamp" => $local->getTimestamp(),
            "{$prefix}_date" => $local->format('d.m.Y'),
            "{$prefix}_time" => $local->format('H:i'),
        ];
    }
}
