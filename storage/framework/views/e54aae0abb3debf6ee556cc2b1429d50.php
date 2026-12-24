
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Smart Campus Parking</title>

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

        .back-link {
            color: #294F78;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: #142B4A;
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
            Forgot Password?
        </h4>

        <p class="text-muted small mb-0">
            Verify your account details to reset your Student or Staff password.
        </p>
    </div>

    <?php if(session('error')): ?>
        <div class="alert alert-danger small">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('password.verify')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">University Email Address</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your university email"
                value="<?php echo e(old('email')); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Registered Phone Number</label>
            <input
                type="text"
                name="phone"
                class="form-control"
                placeholder="Enter your registered phone number"
                value="<?php echo e(old('phone')); ?>"
                required
            >
        </div>

        <button type="submit" class="btn btn-navy w-100">
            Verify Account
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="<?php echo e(route('login')); ?>" class="back-link">
            ← Back to Login
        </a>
    </div>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>