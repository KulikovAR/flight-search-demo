<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\Flights\SupplierEnum;
use Illuminate\Http\JsonResponse;
use RuntimeException;
use Throwable;

class FlightSearchFailedException extends RuntimeException
{
    public function __construct(
        public readonly SupplierEnum $supplier,
        Throwable $cause,
    ) {
        parent::__construct('Поиск авиабилетов временно недоступен, попробуйте позже', previous: $cause);
    }

    /**
     * @return array{supplier: string}
     */
    public function context(): array
    {
        return ['supplier' => $this->supplier->value];
    }

    public function render(): JsonResponse
    {
        return response()->json(['status' => 'error', 'message' => $this->getMessage()], 400);
    }
}
