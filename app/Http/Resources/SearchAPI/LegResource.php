<?php

declare(strict_types=1);

namespace App\Http\Resources\SearchAPI;

use App\Services\Flights\Data\Ticket\Leg;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Leg
 */
class LegResource extends JsonResource
{
    use FormatsFlightTime;

    private const CURRENCY_SYMBOLS = ['rub' => '₽', 'usd' => '$', 'eur' => '€', 'kzt' => '₸', 'try' => '₺', 'thb' => '฿'];

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'airports' => [$this->origin(), $this->destination()],
            'stops' => $this->stops(),
            'total_duration' => $this->durationInMinutes(),
            'airlines' => $this->airlines(),
            'price' => [
                'value' => $this->price->amount,
                'currency' => $this->price->currency,
                'symbol' => self::CURRENCY_SYMBOLS[$this->price->currency] ?? $this->price->currency,
            ],
            ...$this->flightTime('departure', $this->departsAt()),
            ...$this->flightTime('arrival', $this->arrivesAt()),
            'flight' => SegmentResource::collection($this->segments),
            'is_charter' => $this->isCharter,
            'search_id' => $this->booking?->searchId,
            'terms_url_id' => $this->booking?->termsUrlId,
        ];
    }
}
