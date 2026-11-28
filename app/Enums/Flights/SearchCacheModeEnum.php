<?php

declare(strict_types=1);

namespace App\Enums\Flights;

enum SearchCacheModeEnum
{
    case Shared;
    case Isolated;
    case IsolatedRefresh;

    public static function fromFlags(bool $noCache, bool $refresh): self
    {
        return match (true) {
            !$noCache => self::Shared,
            $refresh => self::IsolatedRefresh,
            default => self::Isolated,
        };
    }

    public function keySuffix(): string
    {
        return $this === self::Shared ? '' : ':admin_fresh';
    }

    public function flushesBeforeRead(): bool
    {
        return $this === self::IsolatedRefresh;
    }
}
