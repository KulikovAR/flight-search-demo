<?php

declare(strict_types=1);

namespace App\Events;

use App\Services\Flights\Data\FlightSearchDataset;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class FlightsFetched
{
    use Dispatchable;

    public function __construct(public FlightSearchDataset $dataset)
    {
    }
}
