<?php

declare(strict_types=1);

namespace App\Services\Flights\Suppliers\TravelPayouts;

use App\Services\Flights\Data\Airline;
use App\Services\Flights\Data\Ticket\Leg;

final readonly class DirectionResult
{
    /**
     * @param Leg[] $legs
     * @param array<string, Airline> $airlines
     */
    public function __construct(
        public array $legs = [],
        public array $airlines = [],
        public bool $isComplete = true,
    ) {
    }

    /**
     * @param Leg[] $legs
     * @param array<string, Airline> $airlines
     */
    public function merge(array $legs, array $airlines, bool $isComplete): self
    {
        return new self([...$this->legs, ...$legs], $this->airlines + $airlines, $this->isComplete && $isComplete);
    }
}
