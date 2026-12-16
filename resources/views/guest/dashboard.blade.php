
@extends('layouts.portal')

@section('title', 'Guest Parking Dashboard')

@section('content')

    @php
        $isGuest = true;

        $displayName = session('guest_user.name', 'Guest');
        $role = 'guest';

        $dashboardRoute = route('guest.dashboard');
        $startRoute = route('guest.parking.start');
        $checkoutRoute = route('guest.parking.checkout');
        $extensionRoute = route('guest.parking.extension');
        $logoutRoute = route('guest.logout');
    @endphp

    @include('parking.portal-dashboard')

@endsection
