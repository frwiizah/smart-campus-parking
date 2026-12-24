<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Smart Campus Parking</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-brand">
        <i class="bi bi-p-square-fill"></i>
        <h2>Create Your Account</h2>
        <p>Register to use Smart Campus Parking.</p>
    </div>

    <div class="auth-card">
        <h3>Registration</h3>
        <p class="text-muted">For UiTM students and staff.</p>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register.submit')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo e(old('name')); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Institutional Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo e(old('email')); ?>" required
                       placeholder="studentID@student.uitm.edu.my">
                <small class="text-muted">
                    Student: @student.uitm.edu.my | Staff: @uitm.edu.my
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control"
                    value="<?php echo e(old('phone')); ?>"
                    placeholder="Enter your phone number"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       required minlength="8">
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control" required minlength="8">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Create Account
            </button>
        </form>

        <div class="auth-links">
            <p>Already registered?
                <a href="<?php echo e(route('login')); ?>">Sign in</a>
            </p>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/auth/register.blade.php ENDPATH**/ ?>