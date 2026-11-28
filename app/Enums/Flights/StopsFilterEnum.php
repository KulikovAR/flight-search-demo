<?php

declare(strict_types=1);

namespace App\Enums\Flights;

enum StopsFilterEnum: string
{
    case None = 'none';
    case One = 'one';
    case More = 'more';

    public function matches(int $stops): bool
    {
        return match ($this) {
            self::None => $stops === 0,
            self::One => $stops === 1,
            self::More => $stops >= 2,
        };
    }
}
