
@extends('layouts.portal')

@section('title', 'User Dashboard | Smart Campus Parking')

@section('content')

    @php
        $isGuest = false;

        $displayName = auth()->user()->name;
        $role = auth()->user()->role;

        $dashboardRoute = route('user.dashboard');
        $startRoute = route('user.parking.start');
        $checkoutRoute = route('user.parking.checkout');
        $extensionRoute = route('user.parking.extension');
        $logoutRoute = route('logout');
    @endphp

    @include('parking.portal-dashboard')

@endsection
