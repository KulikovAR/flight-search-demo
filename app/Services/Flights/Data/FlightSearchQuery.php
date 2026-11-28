<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

use App\Enums\Flights\CabinClassEnum;

final readonly class FlightSearchQuery
{
    /**
     * @param array{adults?: int, children?: int, babies?: int} $passengers
     */
    public function __construct(
        public string $from,
        public string $to,
        public string $dateFrom,
        public ?string $dateBack = null,
        public ?CabinClassEnum $cabinClass = CabinClassEnum::Economy,
        public array $passengers = [],
    ) {
    }

    public function isRoundTrip(): bool
    {
        return $this->dateBack !== null;
    }
}
