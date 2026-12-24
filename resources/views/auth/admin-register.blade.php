
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration | Smart Campus Parking</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 12px 40px rgba(20,43,74,.08);
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #E5EDF7;
            color: #244B76;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 9px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .btn-admin {
            background: #142B4A;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-admin:hover {
            background: #294F78;
            color: white;
        }

        a {
            color: #244B76;
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="brand-icon">
        <i class="bi bi-person-plus-fill"></i>
    </div>

    <div class="mb-4">
        <span class="badge text-bg-primary mb-2">
            ADMINISTRATOR PORTAL
        </span>

        <h3 class="fw-bold mb-2">Create Admin Account</h3>

        <p class="text-muted small mb-0">
            Register your administrator credentials.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.register.submit') }}" method="POST">
        @csrf

        <!-- Full Name -->
        <div class="mb-3">
            <label for="name" class="form-label">
                Full Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                placeholder="Enter your full name"
                value="{{ old('name') }}"
                autocomplete="name"
                required
            >
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">
                Administrator Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Enter your email address"
                value="{{ old('email') }}"
                autocomplete="email"
                required
            >
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Minimum 8 characters"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Confirm Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Re-enter your password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <!-- Admin Access Key -->
        <div class="mb-4">
            <label for="access_key" class="form-label">
                Admin Access Key
            </label>

            <input
                type="password"
                id="access_key"
                name="access_key"
                class="form-control"
                placeholder="Enter shared Admin Access Key"
                autocomplete="off"
                required
            >

            @error('access_key')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-admin w-100">
            <i class="bi bi-person-check-fill me-2"></i>
            Create Admin Account
        </button>

    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-1">
            Already have an account?
        </p>

        <a
            href="{{ route('admin.login') }}"
            class="text-decoration-none small fw-semibold"
        >
            Back to Admin Login
        </a>
    </div>

    <div class="text-center mt-3 pt-3 border-top">
        <small class="text-muted">
            Smart Campus Parking Management System
        </small>
    </div>

</div>

</body>
</html>
