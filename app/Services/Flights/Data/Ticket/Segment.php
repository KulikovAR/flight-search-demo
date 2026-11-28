<?php

declare(strict_types=1);

namespace App\Services\Flights\Data\Ticket;

use App\Enums\Flights\CabinClassEnum;
use Carbon\CarbonImmutable;

final readonly class Segment
{
    public function __construct(
        public int $flightNumber,
        public string $airline,
        public string $origin,
        public string $destination,
        public int $departureTimestamp,
        public int $arrivalTimestamp,
        public CabinClassEnum $cabinClass,
        public ?string $aircraft = null,
    ) {
    }

    public function departsAt(): CarbonImmutable
    {
        return CarbonImmutable::createFromTimestamp($this->departureTimestamp);
    }

    public function arrivesAt(): CarbonImmutable
    {
        return CarbonImmutable::createFromTimestamp($this->arrivalTimestamp);
    }

    public function durationInMinutes(): int
    {
        return intdiv($this->arrivalTimestamp - $this->departureTimestamp, 60);
    }
}
