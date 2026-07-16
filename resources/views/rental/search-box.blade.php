                    <div class="relative z-20 -mt-12">
                        <div class="max-w-7xl mx-auto px-6">

                            <div class="bg-white rounded-2xl shadow-2xl p-6">

                                <form action="{{ route('car.search') }}" method="GET">

                                    <div class="grid grid-cols-12 gap-4">

                                        <!-- Pickup Location -->
                                        <!-- Pickup & Drop-off -->
<div class="col-span-12 lg:col-span-5">

    <label class="text-sm text-gray-500 mb-2 block">
        Pick-up
    </label>

    <div class="relative">

        <div class="border rounded-xl h-16 flex items-center px-4">

            <i class="fa-solid fa-location-dot text-gray-400 mr-3 text-lg"></i>

            <!-- Pickup -->
            <div class="flex-1">

                <input
                    type="text"
                    id="pickup_location"
                    placeholder="Search destinations"
                    autocomplete="off"
                    class="w-full outline-none text-lg">

                <input
                    type="hidden"
                    id="pickUpId"
                    name="pickUpId">

            </div>

            <!-- Button -->
            <button
                type="button"
                id="toggleDropOff"
                class="ml-4 bg-green-600 hover:bg-green-700 text-white rounded-lg px-5 py-3 whitespace-nowrap">

                + Drop-off at different location

            </button>

            <!-- Drop-off Input -->
            <div
                id="dropoffWrapper"
                class="hidden flex-1 ml-4 relative">

                <input
                    type="text"
                    id="dropoff_location"
                    placeholder="Drop-off destination"
                    autocomplete="off"
                    class="w-full outline-none text-lg">

                <input
                    type="hidden"
                    id="dropOffId"
                    name="dropOffId">

                <!-- Suggestions -->
                <div
                    id="dropoffSuggestions"
                    class="absolute top-14 left-0 right-0 bg-white rounded-xl shadow-xl border hidden max-h-80 overflow-y-auto z-50">
                </div>

            </div>

        </div>

        <!-- Pickup Suggestions -->
        <div
            id="pickupSuggestions"
            class="absolute left-0 right-0 mt-2 bg-white rounded-xl shadow-xl border hidden max-h-80 overflow-y-auto z-50">
        </div>

    </div>

    <small class="text-gray-400 mt-2 block">
        Enter the first 3 letters and wait for the results.
    </small>

</div>

                                        <!-- Pickup Date -->
                                        <div class="col-span-6 md:col-span-3 lg:col-span-2">

                                            <label class="text-sm text-gray-500 mb-2 block">
                                                Pick-up date
                                            </label>

                                            <div class="border rounded-xl h-16 px-4 flex items-center">

                                                <i class="fa-regular fa-calendar mr-3 text-gray-400"></i>

                                                <input
                                                    type="date"
                                                    name="pickUpDate"
                                                    class="w-full outline-none">

                                            </div>

                                        </div>

                                        <!-- Pickup Time -->
                                        <div class="col-span-6 md:col-span-3 lg:col-span-1">

                                            <label class="text-sm text-gray-500 mb-2 block">
                                                Time
                                            </label>

                                            <div class="border rounded-xl h-16 px-4 flex items-center">

                                                <input
                                                    type="time"
                                                    name="pickUpTime"
                                                    class="w-full outline-none">

                                            </div>

                                        </div>

                                        <!-- Drop Date -->
                                        <div class="col-span-6 md:col-span-3 lg:col-span-2">

                                            <label class="text-sm text-gray-500 mb-2 block">
                                                Drop-off date
                                            </label>

                                            <div class="border rounded-xl h-16 px-4 flex items-center">

                                                <i class="fa-regular fa-calendar mr-3 text-gray-400"></i>

                                                <input
                                                    type="date"
                                                    name="dropOffDate"
                                                    class="w-full outline-none">

                                            </div>

                                        </div>

                                        <!-- Drop Time -->
                                        <div class="col-span-6 md:col-span-3 lg:col-span-1">

                                            <label class="text-sm text-gray-500 mb-2 block">
                                                Time
                                            </label>

                                            <div class="border rounded-xl h-16 px-4 flex items-center">

                                                <input
                                                    type="time"
                                                    name="dropOffTime"
                                                    class="w-full outline-none">

                                            </div>

                                        </div>

                                        <!-- Search Button -->
                                        <div class="col-span-12 lg:col-span-1 flex items-end">

                                            <button
                                                class="bg-green-600 hover:bg-green-700 transition text-white rounded-xl h-16 w-full font-semibold text-lg">

                                                Search

                                            </button>

                                        </div>

                                    </div>

                                    <!-- Bottom Row -->

                                    <div class="flex flex-wrap items-center justify-between mt-6">

                                        <div class="flex items-center gap-3">

                                            <span class="text-gray-500">
                                                Residence:
                                            </span>

                                            <img
                                                src="https://flagcdn.com/w20/in.png"
                                                class="w-5">

                                            <span class="font-medium">
                                                India
                                            </span>

                                            <i class="fa-solid fa-chevron-down text-xs"></i>

                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>
                    </div>

