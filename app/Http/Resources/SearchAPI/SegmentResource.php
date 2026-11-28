<?php

declare(strict_types=1);

namespace App\Http\Resources\SearchAPI;

use App\Services\Flights\Data\Ticket\Segment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Segment
 */
class SegmentResource extends JsonResource
{
    use FormatsFlightTime;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'flight_number' => $this->flightNumber,
            'airline' => $this->airline,
            'aircraft' => $this->aircraft,
            'departure' => $this->origin,
            ...$this->flightTime('departure', $this->departsAt()),
            'arrival' => $this->destination,
            ...$this->flightTime('arrival', $this->arrivesAt()),
            'duration' => $this->durationInMinutes(),
            'class' => $this->cabinClass->value,
        ];
    }
}
