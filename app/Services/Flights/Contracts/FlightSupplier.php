<?php

declare(strict_types=1);

namespace App\Services\Flights\Contracts;

use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Data\FlightSearchDataset;
use App\Services\Flights\Data\FlightSearchQuery;

interface FlightSupplier
{
    public function name(): SupplierEnum;

    public function search(FlightSearchQuery $query): FlightSearchDataset;
}
