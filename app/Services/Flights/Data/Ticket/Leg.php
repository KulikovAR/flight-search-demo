<?php

declare(strict_types=1);

namespace App\Services\Flights\Data\Ticket;

use App\Enums\Flights\CabinClassEnum;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

final readonly class Leg
{
    /**
     * @param non-empty-list<Segment> $segments
     */
    public function __construct(
        public string $id,
        public array $segments,
        public Price $price,
        public bool $isCharter = false,
        public ?BookingLink $booking = null,
    ) {
        if ($segments === []) {
            throw new InvalidArgumentException('A leg has at least one segment.');
        }
    }

    public function origin(): string
    {
        return $this->firstSegment()->origin;
    }

    public function destination(): string
    {
        return $this->lastSegment()->destination;
    }

    public function departsAt(): CarbonImmutable
    {
        return $this->firstSegment()->departsAt();
    }

    public function arrivesAt(): CarbonImmutable
    {
        return $this->lastSegment()->arrivesAt();
    }

    public function stops(): int
    {
        return count($this->segments) - 1;
    }

    public function durationInMinutes(): int
    {
        return intdiv($this->lastSegment()->arrivalTimestamp - $this->firstSegment()->departureTimestamp, 60);
    }

    /**
     * @return string[]
     */
    public function airlines(): array
    {
        return array_values(array_unique(array_map(static fn(Segment $segment): string => $segment->airline, $this->segments)));
    }

    /**
     * @return CabinClassEnum[]
     */
    public function cabinClasses(): array
    {
        $classes = [];
        foreach ($this->segments as $segment) {
            $classes[$segment->cabinClass->value] = $segment->cabinClass;
        }

        return array_values($classes);
    }

    private function firstSegment(): Segment
    {
        return $this->segments[0];
    }

    private function lastSegment(): Segment
    {
        return $this->segments[array_key_last($this->segments)];
    }
}
