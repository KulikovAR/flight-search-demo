<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

final readonly class Airline
{
    public function __construct(
        public string $code,
        public string $name,
    ) {
    }
}
