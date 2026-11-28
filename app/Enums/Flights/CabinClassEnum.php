<?php

declare(strict_types=1);

namespace App\Enums\Flights;

enum CabinClassEnum: string
{
    case Economy = 'eco';
    case Business = 'biz';
}
