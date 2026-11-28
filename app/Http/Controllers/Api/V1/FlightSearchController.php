<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\FlightSearchRequest;
use App\Http\Resources\SearchAPI\FlightSearchResultResource;
use App\Services\Flights\FlightSearchService;

class FlightSearchController extends Controller
{
    public function __invoke(FlightSearchRequest $request, FlightSearchService $flights): FlightSearchResultResource
    {
        return FlightSearchResultResource::make($flights->search(
            $request->toSearchQuery(),
            $request->toResultView(),
            $request->cacheMode(),
            $request->supplier(),
        ));
    }
}
