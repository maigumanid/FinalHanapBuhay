@extends('layouts.app')

{{-- Client nav CSS --}}
@push('styles')
    @vite('resources/css/client-nav.css')
@endpush

{{-- Client pages use a light grey background --}}
@section('body-style', 'background-color: #F2F3F4;')

@section('body')
    @include('components.client-nav')
    @if(request()->routeIs('client.profile'))
        @include('components.moderation-banner')
    @endif
    @yield('content')
@endsection
