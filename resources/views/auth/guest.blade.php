
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Access | Smart Campus Parking</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-page">

<div class="auth-container">
    <div class="auth-card">

        <div class="text-center mb-4">
            <h3>Guest Parking Access</h3>
            <p class="text-muted">
                Access Smart Campus Parking as a campus visitor.
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- ACCESS MODE --}}
        <div class="d-flex gap-2 mb-4">
            <button type="button"
                    class="btn btn-primary w-50"
                    id="newGuestTab"
                    onclick="showGuestForm('new')">
                New Guest
            </button>

            <button type="button"
                    class="btn btn-outline-primary w-50"
                    id="returningGuestTab"
                    onclick="showGuestForm('returning')">
                Returning Guest
            </button>
        </div>

        {{-- NEW GUEST FORM --}}
        <div id="newGuestForm">

            <h5 class="mb-3">Create Guest Access</h5>

            <p class="text-muted small">
                Enter your details to create a Guest Profile.
                Your Guest Reference Code will be generated automatically.
            </p>

            <form method="POST" action="{{ route('guest.access.submit') }}">
                @csrf

                <input type="hidden" name="mode" value="new">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           maxlength="255"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel"
                           name="phone"
                           class="form-control"
                           placeholder="e.g. 0123456789"
                           maxlength="20"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last 4 Digits of IC</label>
                    <input type="text"
                           name="ic_last4"
                           class="form-control"
                           maxlength="4"
                           minlength="4"
                           pattern="[0-9]{4}"
                           inputmode="numeric"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Create Guest Access
                </button>
            </form>

        </div>

        {{-- RETURNING GUEST FORM --}}
        <div id="returningGuestForm" style="display: none;">

            <h5 class="mb-3">Welcome Back!</h5>

            <p class="text-muted small">
                Enter your Guest Reference Code and registered phone number
                to retrieve your previous parking information.
            </p>

            <form method="POST" action="{{ route('guest.access.submit') }}">
                @csrf

                <input type="hidden" name="mode" value="returning">

                <div class="mb-3">
                    <label class="form-label">Guest Reference Code</label>
                    <input type="text"
                           name="guest_token"
                           class="form-control"
                           value="{{ old('guest_token') }}"
                           placeholder="Enter your reference code"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Registered Phone Number</label>
                    <input type="tel"
                           name="phone"
                           class="form-control"
                           placeholder="Enter your registered phone number"
                           maxlength="20"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Retrieve My Guest Account
                </button>
            </form>

            {{-- FORGOT REFERENCE CODE --}}
            <div class="text-center mt-3">
                <a href="{{ route('guest.reference.forgot') }}"
                   class="text-decoration-none small fw-semibold">
                    Forgot Reference Code?
                </a>
            </div>

        </div>

        <div class="auth-links mt-4 text-center">
            <a href="{{ route('login') }}">Back to Login</a>
        </div>

    </div>
</div>

<script>
    function showGuestForm(mode) {
        const newForm = document.getElementById('newGuestForm');
        const returningForm = document.getElementById('returningGuestForm');

        const newTab = document.getElementById('newGuestTab');
        const returningTab = document.getElementById('returningGuestTab');

        if (mode === 'new') {
            newForm.style.display = 'block';
            returningForm.style.display = 'none';

            newTab.className = 'btn btn-primary w-50';
            returningTab.className = 'btn btn-outline-primary w-50';
        } else {
            newForm.style.display = 'none';
            returningForm.style.display = 'block';

            newTab.className = 'btn btn-outline-primary w-50';
            returningTab.className = 'btn btn-primary w-50';
        }
    }
</script>

</body>
</html>
