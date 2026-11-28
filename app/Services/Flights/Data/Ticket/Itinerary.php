<?php

declare(strict_types=1);

namespace App\Services\Flights\Data\Ticket;

final readonly class Itinerary
{
    public function __construct(
        public Leg $outbound,
        public ?Leg $return = null,
    ) {
    }

    /**
     * @return Leg[]
     */
    public function legs(): array
    {
        return array_filter([$this->outbound, $this->return]);
    }

    public function price(): Price
    {
        return $this->return === null ? $this->outbound->price : $this->outbound->price->plus($this->return->price);
    }

    /**
     * @return string[]
     */
    public function airlines(): array
    {
        return array_values(array_unique(array_merge(...array_map(static fn(Leg $leg): array => $leg->airlines(), $this->legs()))));
    }

    /**
     * @return int[]
     */
    public function flightNumbers(): array
    {
        return array_merge(...array_map(
            static fn(Leg $leg): array => array_map(static fn(Segment $segment): int => $segment->flightNumber, $leg->segments),
            $this->legs(),
        ));
    }
}
