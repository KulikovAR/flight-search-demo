<?php

declare(strict_types=1);

namespace App\Http\Resources\SearchAPI;

use App\Services\Flights\Data\Airline;
use App\Services\Flights\Data\FlightSearchResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin FlightSearchResult
 */
class FlightSearchResultResource extends JsonResource
{
    /**
     * @var ?string
     */
    public static $wrap = null;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tickets' => ItineraryResource::collection($this->itineraries),
            'page' => $this->page,
            'page_size' => $this->pageSize,
            'total_pages' => $this->totalPages,
            'total_tickets' => $this->totalItineraries,
            'airlines' => array_map(static fn(Airline $airline): array => ['code' => $airline->code, 'name' => $airline->name], $this->dataset->airlines),
            'filter_airlines' => $this->dataset->carriers(),
            'supplier' => $this->dataset->supplier,
            'is_searching' => !$this->dataset->isComplete,
        ];
    }
}
