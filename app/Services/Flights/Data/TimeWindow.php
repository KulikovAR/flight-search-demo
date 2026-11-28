<?php

declare(strict_types=1);

namespace App\Services\Flights\Data;

use Carbon\CarbonInterface;

final readonly class TimeWindow
{
    public const MINUTES_IN_DAY = 1440;

    public function __construct(
        public int $from,
        public int $to,
    ) {
    }

    public static function between(int $from, int $to): ?self
    {
        if ($from === 0 && $to === self::MINUTES_IN_DAY) {
            return null;
        }

        return new self($from, $to);
    }

    public function contains(CarbonInterface $time): bool
    {
        $minuteOfDay = $time->hour * 60 + $time->minute;

        return $minuteOfDay >= $this->from && $minuteOfDay <= $this->to;
    }
}
