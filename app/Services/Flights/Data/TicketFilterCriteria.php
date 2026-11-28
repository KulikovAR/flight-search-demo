<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

use App\Enums\Flights\StopsFilterEnum;

final readonly class TicketFilterCriteria
{
    /**
     * @param string[] $airlines
     * @param StopsFilterEnum[] $stops
     * @param int[] $routeNumbers
     */
    public function __construct(
        public array $airlines = [],
        public array $stops = [],
        public array $routeNumbers = [],
        public ?TimeWindow $outboundDeparture = null,
        public ?TimeWindow $outboundArrival = null,
        public ?TimeWindow $returnDeparture = null,
        public ?TimeWindow $returnArrival = null,
    ) {
    }
}
