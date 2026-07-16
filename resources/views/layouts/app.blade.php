<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Hero Icons -->
    <script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.js"></script>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>@yield('title', 'Car Rental')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/rental/rental.js'])

    @stack('styles')
</head>

<body class="bg-gray-50">

    <!-- Top Loader -->
    <div id="topLoader" class="top-loader"></div>


    @include('layouts.header')

    <main>
        @yield('content')
    </main>

    {{-- @include('layouts.footer') --}}

    @stack('scripts')

</body>
</html>