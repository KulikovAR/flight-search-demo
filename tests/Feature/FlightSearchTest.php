<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Contracts\FlightSupplier;
use App\Services\Flights\FlightSupplierManager;
use Tests\Fakes\FakeFlightSupplier;
use Tests\TestCase;

class FlightSearchTest extends TestCase
{
    private const QUERY = '/api/search?airport_from=MOW&airport_to=BKK&date=2026-12-10&type=eco&adults=1';

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.stores.redis' => ['driver' => 'array']]);
    }

    private function fake(FlightSupplier $supplier): void
    {
        app(FlightSupplierManager::class)->extend($supplier->name()->value, static fn(): FlightSupplier => $supplier);
    }

    public function test_returns_cheapest_first(): void
    {
        $this->fake(FakeFlightSupplier::answering(SupplierEnum::TravelPayouts, ['SU' => 41000, 'TK' => 37000]));

        $this->getJson(self::QUERY)
            ->assertOk()
            ->assertJsonPath('total_tickets', 2)
            ->assertJsonPath('tickets.0.price', 37000)
            ->assertJsonPath('tickets.0.to.airlines', ['TK'])
            ->assertJsonPath('filter_airlines', ['TK', 'SU']);
    }

    public function test_repeated_search_is_served_from_cache(): void
    {
        $supplier = FakeFlightSupplier::answering(SupplierEnum::TravelPayouts, ['SU' => 41000]);
        $this->fake($supplier);

        $this->getJson(self::QUERY)->assertOk();
        $this->getJson(self::QUERY)->assertOk();

        $this->assertSame(1, $supplier->searches);
    }

    public function test_filters_and_pages_the_cached_dataset(): void
    {
        $this->fake(FakeFlightSupplier::answering(SupplierEnum::TravelPayouts, ['SU' => 41000, 'TK' => 37000, 'S7' => 39000]));

        $this->getJson(self::QUERY . '&airline[]=SU&airline[]=S7')
            ->assertOk()
            ->assertJsonPath('total_tickets', 2)
            ->assertJsonPath('filter_airlines', ['TK', 'S7', 'SU']);
    }

    public function test_falls_back_to_travel_payouts(): void
    {
        $this->fake(FakeFlightSupplier::failing(SupplierEnum::PortBilet, 'SOAP timeout'));
        $this->fake(FakeFlightSupplier::answering(SupplierEnum::TravelPayouts, ['SU' => 41000]));

        $this->getJson(self::QUERY . '&api=port_bilet')
            ->assertOk()
            ->assertJsonPath('supplier', 'travel_payouts');
    }

    public function test_failure_does_not_leak_supplier_error(): void
    {
        $this->fake(FakeFlightSupplier::failing(SupplierEnum::TravelPayouts, 'token=secret at http://10.0.0.5'));

        $this->getJson(self::QUERY . '&api=travel_payouts')
            ->assertStatus(400)
            ->assertJsonPath('status', 'error')
            ->assertJsonMissingPath('exception')
            ->assertDontSee('secret');
    }
}
