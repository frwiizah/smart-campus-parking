
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reference Code Retrieved | Smart Campus Parking</title>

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

        .result-card {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 12px 40px rgba(20, 43, 74, 0.09);
            text-align: center;
        }

        .success-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #E6F6ED;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 22px;
        }

        .page-title {
            color: #142B4A;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .page-description {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 26px;
        }

        .reference-box {
            background: #F0F4F9;
            border: 1px solid #DCE5EF;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .reference-label {
            color: #718096;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .reference-code {
            color: #142B4A;
            font-size: 16px;
            font-weight: 800;
            word-break: break-all;
            letter-spacing: 0.5px;
        }

        .btn-copy {
            width: 100%;
            background: #294F78;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-copy:hover {
            background: #1E426B;
            color: white;
        }

        .btn-continue {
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

        .btn-continue:hover {
            background: #1E426B;
            color: white;
        }

        .security-note {
            color: #8A96A5;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 22px;
        }
    </style>
</head>

<body>

<div class="result-card">

    <div class="success-icon">
        ✓
    </div>

    <h2 class="page-title">
        Reference Code Retrieved!
    </h2>

    <p class="page-description">
        Hello, <strong>{{ $guest->name }}</strong>!
        Your Guest Reference Code has been successfully retrieved.
    </p>

    <div class="reference-box">

        <div class="reference-label">
            Your Guest Reference Code
        </div>

        <div class="reference-code" id="referenceCode">
            {{ $guest->guest_token }}
        </div>

    </div>

    <button type="button"
            class="btn btn-copy"
            onclick="copyReferenceCode()"
            id="copyButton">
        Copy Reference Code
    </button>

    <a href="{{ route('guest.access') }}"
       class="btn btn-continue d-block text-decoration-none">
        Continue to Guest Access
    </a>

    <p class="security-note">
        Keep your Guest Reference Code private.
        You will need this code and your registered phone number
        to access your Guest Parking account again.
    </p>

</div>

<script>
    function copyReferenceCode() {
        const code = document.getElementById('referenceCode').innerText.trim();
        const button = document.getElementById('copyButton');

        navigator.clipboard.writeText(code).then(function () {
            button.innerText = 'Copied Successfully!';
            
            setTimeout(function () {
                button.innerText = 'Copy Reference Code';
            }, 2000);

        }).catch(function () {
            alert('Unable to copy automatically. Please copy the code manually.');
        });
    }
</script>

</body>
</html>
