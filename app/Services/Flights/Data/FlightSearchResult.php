<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

use App\Services\Flights\Data\Ticket\Itinerary;

final readonly class FlightSearchResult
{
    /**
     * @param Itinerary[] $itineraries
     */
    public function __construct(
        public FlightSearchDataset $dataset,
        public array $itineraries,
        public int $page,
        public int $pageSize,
        public int $totalPages,
        public int $totalItineraries,
    ) {
    }
}
