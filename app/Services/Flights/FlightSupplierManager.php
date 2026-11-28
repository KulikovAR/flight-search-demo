<?php

declare(strict_types=1);

namespace App\Services\Flights;

use App\Enums\Flights\SupplierEnum;
use App\Models\GlobalSettings;
use App\Services\Flights\Contracts\FlightSupplier;
use App\Services\Flights\Suppliers\AviaCenter\AviaCenterSupplier;
use App\Services\Flights\Suppliers\PortBilet\PortBiletSupplier;
use App\Services\Flights\Suppliers\TravelPayouts\TravelPayoutsSupplier;
use Illuminate\Container\Attributes\Scoped;
use Illuminate\Support\Manager;

#[Scoped]
class FlightSupplierManager extends Manager
{
    public function supplier(?SupplierEnum $supplier = null): FlightSupplier
    {
        return $this->driver($supplier?->value);
    }

    public function getDefaultDriver(): string
    {
        $configured = SupplierEnum::tryFrom((string) GlobalSettings::query()->where('code', 'api')->value('value'));

        return ($configured ?? SupplierEnum::TravelPayouts)->value;
    }

    protected function createTravelPayoutsDriver(): FlightSupplier
    {
        return $this->container->make(TravelPayoutsSupplier::class);
    }

    protected function createPortBiletDriver(): FlightSupplier
    {
        return $this->container->make(PortBiletSupplier::class);
    }

    protected function createAviaCenterDriver(): FlightSupplier
    {
        return $this->container->make(AviaCenterSupplier::class);
    }
}
