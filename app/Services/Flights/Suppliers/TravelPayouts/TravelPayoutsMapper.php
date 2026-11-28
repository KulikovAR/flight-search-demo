<?php

declare(strict_types=1);

namespace App\Services\Flights\Suppliers\TravelPayouts;

use App\Enums\Flights\CabinClassEnum;
use App\Services\Flights\Data\Airline;
use App\Services\Flights\Data\Ticket\BookingLink;
use App\Services\Flights\Data\Ticket\Leg;
use App\Services\Flights\Data\Ticket\Price;
use App\Services\Flights\Data\Ticket\Segment;

class TravelPayoutsMapper
{
    /**
     * @param array<string, mixed> $proposal
     */
    public function toLeg(array $proposal): Leg
    {
        $terms = current($proposal['terms']);

        return new Leg(
            id: $proposal['sign'],
            segments: array_map($this->toSegment(...), $proposal['segment'][0]['flight']),
            price: new Price((int) round($terms['price']), $terms['currency']),
            isCharter: $proposal['is_charter'] ?? false,
            booking: isset($proposal['search_id'], $terms['url']) ? new BookingLink($proposal['search_id'], (int) $terms['url']) : null,
        );
    }

    /**
     * @param array<string, array{name: string}> $airlines
     *
     * @return array<string, Airline>
     */
    public function toAirlines(array $airlines): array
    {
        return collect($airlines)
            ->map(static fn(array $airline, string $code): Airline => new Airline($code, $airline['name']))
            ->all();
    }

    public function toClassCode(CabinClassEnum $cabinClass): string
    {
        return match ($cabinClass) {
            CabinClassEnum::Economy => 'Y',
            CabinClassEnum::Business => 'C',
        };
    }

    /**
     * @param array<string, mixed> $flight
     */
    private function toSegment(array $flight): Segment
    {
        return new Segment(
            flightNumber: (int) $flight['number'],
            airline: $flight['marketing_carrier'],
            origin: $flight['departure'],
            destination: $flight['arrival'],
            departureTimestamp: $flight['departure_timestamp'],
            arrivalTimestamp: $flight['arrival_timestamp'],
            cabinClass: $flight['trip_class'] === 'C' ? CabinClassEnum::Business : CabinClassEnum::Economy,
            aircraft: $flight['aircraft'] ?? null,
        );
    }
}
