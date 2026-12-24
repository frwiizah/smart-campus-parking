
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Reference Code | Smart Campus Parking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F4F6FA;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .recovery-card {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 12px 40px rgba(20, 43, 74, 0.09);
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: #142B4A;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .page-title {
            color: #142B4A;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .page-description {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .form-label {
            color: #263B53;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #DCE3EC;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #294F78;
            box-shadow: 0 0 0 3px rgba(41, 79, 120, 0.10);
        }

        .btn-recover {
            width: 100%;
            background: #142B4A;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 12px;
        }

        .btn-recover:hover {
            background: #1E426B;
            color: white;
        }

        .back-link {
            color: #294F78;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: #142B4A;
            text-decoration: underline;
        }

        .info-box {
            background: #F0F4F9;
            border: 1px solid #E0E8F1;
            border-radius: 10px;
            padding: 13px;
            color: #52657B;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 22px;
        }
    </style>
</head>

<body>

<div class="recovery-card">

    <div class="brand-icon">
        <i class="bi bi-key-fill"></i>
        🔑
    </div>

    <h2 class="page-title">Forgot Reference Code?</h2>

    <p class="page-description">
        Enter the phone number and last four digits of your IC
        registered with your Guest Profile to retrieve your
        Guest Reference Code.
    </p>

    <div class="info-box">
        <strong>Verification required</strong><br>
        Please provide the same information used when you
        first registered for Guest Parking Access.
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('guest.reference.retrieve') }}"
          method="POST">

        @csrf

        <div class="mb-3">
            <label for="phone" class="form-label">
                Registered Phone Number
            </label>

            <input type="text"
                   class="form-control"
                   id="phone"
                   name="phone"
                   value="{{ old('phone') }}"
                   placeholder="e.g. 0123456789"
                   maxlength="20"
                   required>
        </div>

        <div class="mb-3">
            <label for="ic_last4" class="form-label">
                Last 4 Digits of IC Number
            </label>

            <input type="text"
                   class="form-control"
                   id="ic_last4"
                   name="ic_last4"
                   placeholder="e.g. 1234"
                   maxlength="4"
                   pattern="[0-9]{4}"
                   inputmode="numeric"
                   required>
        </div>

        <button type="submit" class="btn btn-recover">
            Retrieve Reference Code
        </button>

    </form>

    <div class="text-center mt-4">
        <a href="{{ route('guest.access') }}"
           class="back-link">
            ← Back to Guest Access
        </a>
    </div>

</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">

</body>
</html>
