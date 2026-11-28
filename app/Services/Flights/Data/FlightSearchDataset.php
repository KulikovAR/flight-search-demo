<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Data\Ticket\Itinerary;

final readonly class FlightSearchDataset
{
    /**
     * @var list<Itinerary>
     */
    public array $itineraries;

    /**
     * @param Itinerary[] $itineraries
     * @param array<string, Airline> $airlines
     */
    public function __construct(
        public SupplierEnum $supplier,
        array $itineraries,
        public array $airlines = [],
        public bool $isComplete = true,
    ) {
        usort($itineraries, static fn(Itinerary $a, Itinerary $b): int => $a->price()->amount <=> $b->price()->amount);
        $this->itineraries = $itineraries;
    }

    public function isCacheable(): bool
    {
        return $this->isComplete && $this->itineraries !== [];
    }

    /**
     * @return string[]
     */
    public function carriers(): array
    {
        return array_values(array_unique(array_merge(...array_map(
            static fn(Itinerary $itinerary): array => $itinerary->airlines(),
            $this->itineraries,
        ))));
    }

    public function cheapest(int $count): self
    {
        return new self($this->supplier, array_slice($this->itineraries, 0, $count), $this->airlines, $this->isComplete);
    }
}
