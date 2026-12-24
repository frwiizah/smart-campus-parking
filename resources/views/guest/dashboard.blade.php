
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

    {{-- Guest Reference Code --}}
    @if(session('guest_reference_code'))
        <div class="alert alert-info border-0 shadow-sm mb-4">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-shield-lock-fill fs-3"></i>

                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">
                        Your Guest Reference Code
                    </h6>

                    <p class="small mb-2">
                        Save this code together with your phone number.
                        You will need both to access your Guest account again.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <code id="guestReferenceCode"
                              class="bg-white text-dark rounded px-3 py-2 fw-bold">
                            {{ session('guest_reference_code') }}
                        </code>

                        <button type="button"
                                class="btn btn-sm btn-primary"
                                onclick="copyGuestReference()">
                            <i class="bi bi-clipboard me-1"></i>
                            Copy Code
                        </button>
                    </div>

                    <small class="text-danger d-block mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Keep this code private. It is required for returning Guest access.
                    </small>
                </div>
            </div>
        </div>
    @endif

    @include('parking.portal-dashboard')

    <script>
        function copyGuestReference() {
            const code = document.getElementById('guestReferenceCode');

            if (!code) {
                return;
            }

            navigator.clipboard.writeText(code.textContent.trim())
                .then(() => {
                    alert('Guest Reference Code copied successfully.');
                })
                .catch(() => {
                    alert('Unable to copy automatically. Please select and copy the code manually.');
                });
        }
    </script>

@endsection
