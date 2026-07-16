<?php

namespace App\RentApi\Controllers;

use App\RentApi\Utils\RentalApiHelper;
use Illuminate\Http\Request;

class RentalApiController
{
    public function searchAvailableCars(Request $request)
    {
        $api = new RentalApiHelper();

        $data = $api->searchCars(
            $request->input('pickUpId'),
            $request->input('pickUpDate'),
            $request->input('pickUpTime'),
            $request->input('dropOffDate'),
            $request->input('dropOffTime'),
            $request->input('dropOffId', ''),
            $request->input('sortBy', 'recommended'),
            $request->input('driverAge', 30),
            $request->input('carType', ''),
            $request->input('supplier', ''),
            $request->input('transmission', ''),
            $request->input('units', 'metric'),
            $request->input('languageCode', 'en-us'),
            $request->input('currencyCode', 'USD'),
            $request->input('countryFlag', 'us')
        );

        if (isset($data['error'])) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch available cars.',
                'data' => $data
            ], 500);
        }



        return view('cars.search-results', [
    'cars' => $data['data']['search_results']
]);
    }

    public function autoComplete(Request $request)
    {
        $api = new RentalApiHelper();

        $data = $api->autoComplete(
            $request->input('query'),
            $request->input('languageCode', 'en-us'),
            $request->input('countryFlag', 'us')
        );

        return response()->json([
            'status' => !isset($data['error']),
            'data'   => $data
        ]);
    }
}