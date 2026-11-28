<?php

declare(strict_types=1);

namespace App\Services\Flights\Suppliers\TravelPayouts;

use App\Enums\Flights\CabinClassEnum;
use App\Enums\Flights\SupplierEnum;
use App\Events\FlightsFetched;
use App\Services\Flights\Contracts\FlightSupplier;
use App\Services\Flights\Data\FlightSearchDataset;
use App\Services\Flights\Data\FlightSearchQuery;
use App\Services\Flights\Data\Ticket\Itinerary;
use App\Services\Flights\Data\Ticket\Leg;
use App\Services\TravelPayoutsClient;

final readonly class TravelPayoutsSupplier implements FlightSupplier
{
    public function __construct(
        private TravelPayoutsClient $client,
        private TravelPayoutsMapper $mapper,
    ) {
    }

    public function name(): SupplierEnum
    {
        return SupplierEnum::TravelPayouts;
    }

    public function search(FlightSearchQuery $query): FlightSearchDataset
    {
        $outbound = $this->searchDirection($query, $query->from, $query->to, $query->dateFrom);
        $return = $query->isRoundTrip() ? $this->searchDirection($query, $query->to, $query->from, $query->dateBack) : null;

        $dataset = new FlightSearchDataset(
            supplier: $this->name(),
            itineraries: $return === null ? $this->oneWay($outbound->legs) : $this->roundTrips($outbound->legs, $return->legs),
            airlines: $outbound->airlines + ($return->airlines ?? []),
            isComplete: $outbound->isComplete && ($return->isComplete ?? true),
        );

        if ($dataset->isComplete) {
            FlightsFetched::dispatch($dataset);
        }

        return $dataset;
    }

    private function searchDirection(FlightSearchQuery $query, string $from, string $to, string $date): DirectionResult
    {
        $result = new DirectionResult();

        foreach ($query->cabinClass === null ? CabinClassEnum::cases() : [$query->cabinClass] as $cabinClass) {
            $response = $this->client->search($from, $to, $date, $this->mapper->toClassCode($cabinClass), $query->passengers);

            $result = $result->merge(
                legs: array_map($this->mapper->toLeg(...), $response['proposals'] ?? []),
                airlines: $this->mapper->toAirlines($response['airlines'] ?? []),
                isComplete: !$this->client->isSearching(),
            );
        }

        return $result;
    }

    /**
     * @param Leg[] $legs
     *
     * @return Itinerary[]
     */
    private function oneWay(array $legs): array
    {
        return array_map(static fn(Leg $leg): Itinerary => new Itinerary($leg), $legs);
    }

    /**
     * @param Leg[] $outbound
     * @param Leg[] $return
     *
     * @return Itinerary[]
     */
    private function roundTrips(array $outbound, array $return): array
    {
        $returnsByKey = [];
        foreach ($return as $leg) {
            $returnsByKey[$this->pairingKey($leg)][] = $leg;
        }

        $itineraries = [];
        foreach ($outbound as $to) {
            foreach ($returnsByKey[$this->pairingKey($to)] ?? [] as $from) {
                $itineraries[] = new Itinerary($to, $from);
            }
        }

        return $itineraries;
    }

    private function pairingKey(Leg $leg): string
    {
        $airlines = $leg->airlines();
        $cabinClasses = array_map(static fn(CabinClassEnum $cabinClass): string => $cabinClass->value, $leg->cabinClasses());
        sort($airlines);
        sort($cabinClasses);

        return implode(',', $airlines) . '/' . implode(',', $cabinClasses);
    }
}
