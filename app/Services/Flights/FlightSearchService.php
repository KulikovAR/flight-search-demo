<?php

declare(strict_types=1);

namespace App\Services\Flights;

use App\Enums\Flights\SearchCacheModeEnum;
use App\Enums\Flights\SupplierEnum;
use App\Exceptions\FlightSearchFailedException;
use App\Services\Flights\Cache\SupplierCache;
use App\Services\Flights\Data\FlightSearchDataset;
use App\Services\Flights\Data\FlightSearchQuery;
use App\Services\Flights\Data\FlightSearchResult;
use App\Services\Flights\Data\ResultView;
use App\Services\Flights\Filtering\TicketFilterService;
use Illuminate\Container\Attributes\Config;
use Illuminate\Support\Facades\Log;
use Throwable;

class FlightSearchService
{
    public function __construct(
        private readonly FlightSupplierManager $suppliers,
        private readonly SupplierCache $cache,
        private readonly TicketFilterService $filter,
        #[Config('flights.fallback_supplier')]
        private readonly SupplierEnum $fallback,
        #[Config('flights.page_size')]
        private readonly int $pageSize,
    ) {
    }

    /**
     * @throws FlightSearchFailedException
     */
    public function search(
        FlightSearchQuery $query,
        ResultView $view = new ResultView(),
        SearchCacheModeEnum $cacheMode = SearchCacheModeEnum::Shared,
        ?SupplierEnum $supplier = null,
    ): FlightSearchResult {
        return $this->present($this->fetch($query, $cacheMode, $supplier), $view);
    }

    private function fetch(FlightSearchQuery $query, SearchCacheModeEnum $cacheMode, ?SupplierEnum $supplier): FlightSearchDataset
    {
        $primary = $this->cache->decorate($this->suppliers->supplier($supplier), $cacheMode);

        try {
            return $primary->search($query);
        } catch (Throwable $error) {
            if ($primary->name() === $this->fallback) {
                throw new FlightSearchFailedException($primary->name(), $error);
            }

            Log::warning('Flight supplier failed, falling back', [
                'supplier' => $primary->name()->value,
                'fallback' => $this->fallback->value,
                'error' => $error->getMessage(),
            ]);
        }

        try {
            return $this->cache->decorate($this->suppliers->supplier($this->fallback), $cacheMode)->search($query);
        } catch (Throwable $error) {
            throw new FlightSearchFailedException($this->fallback, $error);
        }
    }

    private function present(FlightSearchDataset $dataset, ResultView $view): FlightSearchResult
    {
        $matching = $this->filter->filter($dataset->itineraries, $view->filters);
        $pages = array_chunk($matching, $this->pageSize);

        return new FlightSearchResult(
            dataset: $dataset,
            itineraries: $pages[$view->page - 1] ?? [],
            page: $view->page,
            pageSize: $this->pageSize,
            totalPages: count($pages),
            totalItineraries: count($matching),
        );
    }
}
