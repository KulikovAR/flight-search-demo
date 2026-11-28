<?php

declare(strict_types=1);

namespace App\Services\Flights\Filtering;

use App\Enums\Flights\StopsFilterEnum;
use App\Services\Flights\Data\Ticket\Itinerary;
use App\Services\Flights\Data\TicketFilterCriteria;
use App\Services\Flights\Data\TimeWindow;
use Carbon\CarbonImmutable;
use Illuminate\Container\Attributes\Config;

class TicketFilterService
{
    public function __construct(
        #[Config('app.timezone')]
        private readonly string $timezone,
    ) {
    }

    /**
     * @param Itinerary[] $itineraries
     *
     * @return list<Itinerary>
     */
    public function filter(array $itineraries, TicketFilterCriteria $criteria): array
    {
        return array_values(array_filter($itineraries, fn(Itinerary $itinerary): bool => $this->matches($itinerary, $criteria)));
    }

    private function matches(Itinerary $itinerary, TicketFilterCriteria $criteria): bool
    {
        $outbound = $itinerary->outbound;
        $return = $itinerary->return;

        return $this->matchesAirlines($itinerary, $criteria->airlines)
            && $this->matchesStops($outbound->stops(), $criteria->stops)
            && $this->matchesRoute($itinerary, $criteria->routeNumbers)
            && $this->isWithin($outbound->departsAt(), $criteria->outboundDeparture)
            && $this->isWithin($outbound->arrivesAt(), $criteria->outboundArrival)
            && ($return === null || $this->isWithin($return->departsAt(), $criteria->returnDeparture))
            && ($return === null || $this->isWithin($return->arrivesAt(), $criteria->returnArrival));
    }

    /**
     * @param string[] $airlines
     */
    private function matchesAirlines(Itinerary $itinerary, array $airlines): bool
    {
        return $airlines === [] || array_intersect($itinerary->airlines(), $airlines) !== [];
    }

    /**
     * @param StopsFilterEnum[] $rules
     */
    private function matchesStops(int $stops, array $rules): bool
    {
        return $rules === [] || array_any($rules, static fn(StopsFilterEnum $rule): bool => $rule->matches($stops));
    }

    /**
     * @param int[] $routeNumbers
     */
    private function matchesRoute(Itinerary $itinerary, array $routeNumbers): bool
    {
        return array_diff($routeNumbers, $itinerary->flightNumbers()) === [];
    }

    private function isWithin(CarbonImmutable $time, ?TimeWindow $window): bool
    {
        return $window === null || $window->contains($time->setTimezone($this->timezone));
    }
}
