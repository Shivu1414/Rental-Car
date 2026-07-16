<header class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
                <span class="text-xl font-bold text-gray-800">
                </span>
            </div>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ url('/') }}"
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Home
                </a>

                <a href="#"
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Cars
                </a>

                <a href="#"
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Bookings
                </a>

                <a href="#"
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Contact
                </a>
            </nav>

            <!-- Right Side -->
            <div class="flex items-center space-x-4">

                <button
                    class="border px-4 py-2 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                    Login
                </button>

                <button
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition cursor-pointer">
                    Register
                </button>

            </div>

        </div>
    </div>
</header>