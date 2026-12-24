
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Smart Campus Parking</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .reset-card {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 10px 35px rgba(20, 43, 74, 0.08);
        }

        .brand {
            color: #142B4A;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .brand-subtitle {
            color: #7A8797;
            font-size: 12px;
            letter-spacing: 1.2px;
            font-weight: 600;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #34445A;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #DCE2EA;
            border-radius: 9px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #294F78;
            box-shadow: 0 0 0 3px rgba(41, 79, 120, 0.1);
        }

        .btn-navy {
            background: #142B4A;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px;
            font-weight: 600;
        }

        .btn-navy:hover {
            background: #1E426B;
            color: white;
        }

        .email-display {
            background: #F4F6FA;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            color: #52647A;
        }
    </style>
</head>

<body>

<div class="reset-card">

    <div class="text-center mb-4">
        <div class="brand">SMART CAMPUS PARKING</div>
        <div class="brand-subtitle mt-1">TIME-LIMIT MANAGEMENT SYSTEM</div>
    </div>

    <div class="text-center mb-4">
        <h4 class="fw-bold mb-2" style="color:#142B4A;">
            Reset Password
        </h4>

        <p class="text-muted small mb-0">
            Create a new password for your account.
        </p>
    </div>

    <div class="email-display mb-4">
        <strong>Account:</strong> <?php echo e($email); ?>

    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('password.update')); ?>">
        <?php echo csrf_field(); ?>

        <input type="hidden" name="token" value="<?php echo e($resetToken); ?>">

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your new password"
                minlength="8"
                required
                autocomplete="new-password"
            >
            <small class="text-muted">
                Minimum 8 characters.
            </small>
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm New Password</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Re-enter your new password"
                minlength="8"
                required
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn btn-navy w-100">
            Reset Password
        </button>
    </form>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/auth/reset-password.blade.php ENDPATH**/ ?>