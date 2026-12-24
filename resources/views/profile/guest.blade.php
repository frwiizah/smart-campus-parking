
@extends('layouts.portal')

@section('title', 'My Guest Profile')

@section('content')

@php
    $isGuest = true;
    $displayName = $guest->name;
    $role = 'guest';
    $dashboardRoute = route('guest.dashboard');
    $logoutRoute = route('guest.logout');
@endphp

<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">My Guest Profile</h3>
        <p class="text-muted mb-0">
            View your Guest information and retrieve your reference code.
        </p>
    </div>

    <div class="row g-4">

        {{-- Guest Information --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-person-circle text-primary fs-3"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                Guest Information
                            </h5>

                            <span class="badge bg-info text-dark">
                                Guest Account
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small mb-1">
                            Full Name
                        </label>
                        <div class="fw-semibold">
                            {{ $guest->name }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small mb-1">
                            Phone Number
                        </label>
                        <div class="fw-semibold">
                            {{ $guest->phone }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small mb-1">
                            IC Last 4 Digits
                        </label>
                        <div class="fw-semibold">
                            ****{{ $guest->ic_last4 }}
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small mb-1">
                            Registered On
                        </label>
                        <div class="fw-semibold">
                            {{ $guest->created_at?->format('d M Y, h:i A') ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Guest Reference Code --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="rounded-circle bg-success bg-opacity-10 p-3 d-inline-block mb-3">
                        <i class="bi bi-shield-lock-fill text-success fs-3"></i>
                    </div>

                    <h5 class="fw-bold mb-2">
                        Guest Reference Code
                    </h5>

                    <p class="text-muted small">
                        Use this code together with your registered
                        phone number whenever you return to the system.
                    </p>

                    <div class="bg-light rounded p-3 mb-3">
                        <code id="guestReferenceCode"
                              class="text-dark fw-bold text-break">
                            {{ $guest->guest_token }}
                        </code>
                    </div>

                    <button type="button"
                            class="btn btn-primary w-100"
                            onclick="copyGuestReference()">

                        <i class="bi bi-clipboard me-2"></i>
                        Copy Reference Code

                    </button>

                    <div class="alert alert-warning small mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Keep your reference code private.
                    </div>

                </div>
            </div>

        </div>

    </div>

    <div class="mt-4">
        <a href="{{ route('guest.dashboard') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Dashboard
        </a>
    </div>

</div>

<script>
function copyGuestReference() {
    const code = document.getElementById('guestReferenceCode');

    if (!code) return;

    navigator.clipboard.writeText(code.textContent.trim())
        .then(() => {
            alert('Guest Reference Code copied successfully.');
        })
        .catch(() => {
            alert('Unable to copy automatically. Please copy the code manually.');
        });
}
</script>

@endsection
