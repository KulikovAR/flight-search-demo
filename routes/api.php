<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\FlightSearchController;
use Illuminate\Support\Facades\Route;

Route::get('search', FlightSearchController::class)->name('flights.search');
