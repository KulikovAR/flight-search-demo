<?php

declare(strict_types=1);

namespace App\Services\Flights\Data\Ticket;

final readonly class BookingLink
{
    public function __construct(
        public string $searchId,
        public int $termsUrlId,
    ) {
    }
}
