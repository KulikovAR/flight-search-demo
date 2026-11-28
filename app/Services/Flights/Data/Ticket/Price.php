<?php

declare(strict_types=1);

namespace App\Services\Flights\Data\Ticket;

use InvalidArgumentException;

final readonly class Price
{
    public function __construct(
        public int $amount,
        public string $currency,
    ) {
    }

    public function plus(self $other): self
    {
        if ($other->currency !== $this->currency) {
            throw new InvalidArgumentException("Cannot add {$other->currency} to {$this->currency}.");
        }

        return new self($this->amount + $other->amount, $this->currency);
    }
}
