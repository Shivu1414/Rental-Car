@extends('layouts.app')

@section('content')

<div class="bg-gray-100 min-h-screen py-8">

    <div class="max-w-7xl mx-auto px-4">

        <!-- Heading -->

        <div class="mb-6">

            <h1 class="text-3xl font-bold">
                {{ count($cars) }} Cars Available
            </h1>

            <p class="text-gray-500 mt-2">
                Choose the best car for your trip
            </p>

        </div>

        @foreach($cars as $car)

        <div class="bg-white rounded-2xl shadow mb-6 overflow-hidden">

            <div class="grid grid-cols-12">

                <!-- Car Image -->

                <div class="col-span-12 md:col-span-3 p-6">

                    <img
                        src="{{ $car['vehicle_info']['image_url'] }}"
                        class="w-full object-contain">

                </div>

                <!-- Car Details -->

                <div class="col-span-12 md:col-span-6 border-r p-6">

                    <h2 class="text-2xl font-bold">

                        {{ $car['vehicle_info']['v_name'] }}

                    </h2>

                    <p class="text-gray-500 mt-1">

                        {{ $car['vehicle_info']['group'] }}
                        {{ $car['vehicle_info']['group_or_similar'] }}

                    </p>

                    <!-- Specifications -->

                    <div class="flex flex-wrap gap-5 mt-5 text-gray-700">

                        <span>
                            🚘 {{ $car['vehicle_info']['transmission'] }}
                        </span>

                        <span>
                            👤 {{ $car['vehicle_info']['seats'] }} Seats
                        </span>

                        <span>
                            🚪 {{ $car['vehicle_info']['doors'] }} Doors
                        </span>

                        @if($car['vehicle_info']['aircon'])
                        <span>
                            ❄ Air Conditioning
                        </span>
                        @endif

                    </div>

                    <div class="mt-5 text-green-700 font-semibold">

                        {{ $car['vehicle_info']['mileage'] }}

                    </div>

                    @if($car['vehicle_info']['free_cancellation'])

                    <div class="mt-2 text-green-600">

                        ✔ Free Cancellation

                    </div>

                    @endif

                    @if(count($car['freebies']))

                    <div class="mt-2">

                        @foreach($car['freebies'] as $free)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm mr-2">

                                {{ $free }}

                            </span>

                        @endforeach

                    </div>

                    @endif

                </div>

                <!-- Right Side -->

                <div class="col-span-12 md:col-span-3 p-6 flex flex-col justify-between">

                    <div>

                        <div class="flex items-center gap-3">

                            <img
                                src="{{ $car['supplier_info']['logo_url'] }}"
                                class="w-12 h-12 object-contain">

                            <div>

                                <div class="font-semibold">

                                    {{ $car['supplier_info']['name'] }}

                                </div>

                                <div class="text-sm text-gray-500">

                                    {{ $car['supplier_info']['location_type'] }}

                                </div>

                            </div>

                        </div>

                        <div class="mt-5">

                            <div class="flex items-center gap-2">

                                <span class="bg-blue-600 text-white px-2 py-1 rounded font-bold">

                                    {{ $car['rating_info']['average'] }}

                                </span>

                                <div>

                                    <div class="font-semibold">

                                        {{ $car['rating_info']['average_text'] }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        {{ $car['rating_info']['no_of_ratings'] }}
                                        Reviews

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="text-right mt-8">

                        @if($car['pricing_info']['drive_away_price_before'])

                        <div class="line-through text-gray-400">

                            {{ $car['pricing_info']['currency'] }}

                            {{ number_format($car['pricing_info']['drive_away_price_before'],2) }}

                        </div>

                        @endif

                        <div class="text-4xl font-bold text-green-600">

                            {{ $car['pricing_info']['currency'] }}

                            {{ number_format($car['pricing_info']['drive_away_price'],2) }}

                        </div>

                        <div class="text-sm text-gray-500 mt-2">

                            Pay at Pick-up

                        </div>

                        <a
                            href="{{ $car['forward_url'] }}"
                            target="_blank"
                            class="inline-block mt-5 bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold">

                            View Deal

                        </a>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection