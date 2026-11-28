<?php

declare(strict_types=1);

namespace App\Http\Resources\SearchAPI;

use App\Services\Flights\Data\Ticket\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Itinerary
 */
class ItineraryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'to' => LegResource::make($this->outbound),
            'from' => $this->return === null ? null : LegResource::make($this->return),
            'price' => $this->price()->amount,
        ];
    }
}
