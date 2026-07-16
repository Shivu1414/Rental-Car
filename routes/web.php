<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Rental\RentalController;
use App\RentApi\Controllers\RentalApiController;

Route::view('', 'rental.index');
Route::get('/car-search', [RentalApiController::class, 'searchAvailableCars'])->name('car.search');
Route::get('/car/auto-complete', [RentalApiController::class, 'autoComplete']);