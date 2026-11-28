<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Flights\CabinClassEnum;
use App\Enums\Flights\SearchCacheModeEnum;
use App\Enums\Flights\StopsFilterEnum;
use App\Enums\Flights\SupplierEnum;
use App\Services\Flights\Data\FlightSearchQuery;
use App\Services\Flights\Data\ResultView;
use App\Services\Flights\Data\TicketFilterCriteria;
use App\Services\Flights\Data\TimeWindow;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlightSearchRequest extends FormRequest
{
    private const PASSENGER_GROUPS = ['adults', 'children', 'babies'];

    private const ANY_CABIN_CLASS = 'any';

    private const TIME_WINDOWS = ['time_trip_from', 'time_trip_to', 'time_back_from', 'time_back_to'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'airport_from' => ['required', 'string'],
            'airport_to' => ['required', 'string'],
            'date' => ['required', 'date'],
            'date_back' => ['nullable', 'date'],
            'type' => ['required', Rule::in([...array_column(CabinClassEnum::cases(), 'value'), self::ANY_CABIN_CLASS])],
            'adults' => ['nullable', 'integer', 'min:0'],
            'children' => ['nullable', 'integer', 'min:0'],
            'babies' => ['nullable', 'integer', 'min:0'],
            'page' => ['nullable', 'integer', 'min:1'],
            'api' => ['nullable', Rule::enum(SupplierEnum::class)],
            'no_cache' => ['nullable', 'boolean'],
            'refresh' => ['nullable', 'boolean'],
            'airline' => ['nullable', 'array'],
            'airline.*' => ['nullable', 'string'],
            'stops' => ['nullable', 'array'],
            'stops.*' => [Rule::enum(StopsFilterEnum::class)],
            'route' => ['nullable', 'array'],
            'route.*' => ['nullable', 'integer'],
        ];

        foreach (self::TIME_WINDOWS as $field) {
            $rules[$field] = ['nullable', 'array', 'size:2'];
            $rules["{$field}.*"] = ['integer', 'between:0,' . TimeWindow::MINUTES_IN_DAY];
        }

        return $rules;
    }

    public function toSearchQuery(): FlightSearchQuery
    {
        $input = $this->safe();

        return new FlightSearchQuery(
            from: $input->string('airport_from')->toString(),
            to: $input->string('airport_to')->toString(),
            dateFrom: $input->string('date')->toString(),
            dateBack: $input->filled('date_back') ? $input->string('date_back')->toString() : null,
            cabinClass: CabinClassEnum::tryFrom($input->string('type')->toString()),
            passengers: collect(self::PASSENGER_GROUPS)
                ->mapWithKeys(static fn(string $group): array => [$group => $input->integer($group)])
                ->filter(static fn(int $count): bool => $count > 0)
                ->all(),
        );
    }

    public function toResultView(): ResultView
    {
        $input = $this->safe();

        return new ResultView(
            filters: new TicketFilterCriteria(
                airlines: array_values(array_filter($input->array('airline'))),
                stops: $input->enums('stops', StopsFilterEnum::class),
                routeNumbers: array_map('intval', array_values(array_filter($input->array('route')))),
                outboundDeparture: $this->timeWindow('time_trip_from'),
                outboundArrival: $this->timeWindow('time_trip_to'),
                returnDeparture: $this->timeWindow('time_back_from'),
                returnArrival: $this->timeWindow('time_back_to'),
            ),
            page: $input->integer('page', 1),
        );
    }

    public function cacheMode(): SearchCacheModeEnum
    {
        $input = $this->safe();

        return SearchCacheModeEnum::fromFlags($input->boolean('no_cache'), $input->boolean('refresh'));
    }

    public function supplier(): ?SupplierEnum
    {
        return $this->safe()->enum('api', SupplierEnum::class);
    }

    private function timeWindow(string $field): ?TimeWindow
    {
        $range = array_values($this->safe()->array($field));

        return count($range) === 2 ? TimeWindow::between((int) $range[0], (int) $range[1]) : null;
    }
}
