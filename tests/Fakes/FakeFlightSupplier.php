<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Enums\Flights\CabinClassEnum;
use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Contracts\FlightSupplier;
use App\Services\Flights\Data\FlightSearchDataset;
use App\Services\Flights\Data\FlightSearchQuery;
use App\Services\Flights\Data\Ticket\Itinerary;
use App\Services\Flights\Data\Ticket\Leg;
use App\Services\Flights\Data\Ticket\Price;
use App\Services\Flights\Data\Ticket\Segment;
use RuntimeException;

final class FakeFlightSupplier implements FlightSupplier
{
    public int $searches = 0;

    /**
     * @param Itinerary[] $itineraries
     */
    private function __construct(
        private readonly SupplierEnum $name,
        private readonly array $itineraries,
        private readonly ?string $failure = null,
    ) {
    }

    /**
     * @param array<string, int> $pricesByAirline
     */
    public static function answering(SupplierEnum $name, array $pricesByAirline): self
    {
        return new self($name, array_map(self::itinerary(...), array_keys($pricesByAirline), $pricesByAirline));
    }

    public static function failing(SupplierEnum $name, string $message): self
    {
        return new self($name, [], $message);
    }

    public function name(): SupplierEnum
    {
        return $this->name;
    }

    public function search(FlightSearchQuery $query): FlightSearchDataset
    {
        $this->searches++;

        if ($this->failure !== null) {
            throw new RuntimeException($this->failure);
        }

        return new FlightSearchDataset($this->name, $this->itineraries);
    }

    private static function itinerary(string $airline, int $price): Itinerary
    {
        $departure = strtotime('2026-12-10 10:00 UTC');

        return new Itinerary(new Leg(
            id: "{$airline}-{$price}",
            segments: [new Segment(100, $airline, 'SVO', 'BKK', $departure, $departure + 9 * 3600, CabinClassEnum::Economy)],
            price: new Price($price, 'rub'),
        ));
    }
}
