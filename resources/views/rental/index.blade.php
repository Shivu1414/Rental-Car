@extends('layouts.app')

@section('title', 'Car Rental')

@section('content')

    @include('rental.hero')
    @include('rental.offers')
    @include('rental.trust')

    {{-- @include('home.benefits') --}}
    {{-- @include('home.destinations') --}}
    {{-- @include('home.experiences') --}}
    {{-- @include('home.oneway') --}}
    {{-- @include('home.faq') --}}

@endsection

@push('scripts')
    @vite('resources/js/rental/rental.js')
@endpush