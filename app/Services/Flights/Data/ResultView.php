<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

final readonly class ResultView
{
    public function __construct(
        public TicketFilterCriteria $filters = new TicketFilterCriteria(),
        public int $page = 1,
    ) {
    }
}
