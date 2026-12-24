


<?php $__env->startSection('title', 'My Profile | Smart Campus Parking'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $isAdmin = $user->role === 'admin';
    $roleLabel = ucfirst($user->role);
    $isActive = (bool) $user->is_active;
?>

<style>
    .profile-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h2 {
        color: #142B4A;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .profile-heading p {
        color: #718096;
        margin: 0;
    }

    .profile-header-card {
        background: linear-gradient(120deg, #142B4A, #294F78);
        color: white;
        border-radius: 16px;
        padding: 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(20, 43, 74, 0.12);
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        min-width: 75px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.16);
        border: 2px solid rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .profile-header-card h3 {
        margin: 0 0 7px;
        font-weight: 700;
    }

    .profile-header-card p {
        margin: 0;
        color: #dce6f2;
    }

    .profile-role {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 12px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.15);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-card {
        background: white;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20, 43, 74, 0.04);
    }

    .profile-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        padding-bottom: 16px;
        border-bottom: 1px solid #edf0f4;
    }

    .profile-card-title .title-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #edf3fa;
        color: #1E426B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .profile-card-title h5 {
        color: #142B4A;
        font-weight: 700;
        margin: 0;
    }

    .profile-card-title small {
        color: #8995a5;
    }

    .profile-label {
        color: #40536b;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .profile-input {
        border: 1px solid #dce3ec;
        border-radius: 9px;
        padding: 11px 13px;
        min-height: 45px;
        font-size: 14px;
    }

    .profile-input:focus {
        border-color: #294F78;
        box-shadow: 0 0 0 3px rgba(41, 79, 120, 0.10);
    }

    .profile-readonly {
        background: #f5f7fa;
        color: #66758a;
    }

    .profile-save-btn {
        background: #1E426B;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .profile-save-btn:hover {
        background: #142B4A;
        color: white;
    }

    .profile-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 13px;
        font-weight: 650;
    }

    .profile-status.active {
        background: #e8f7ee;
        color: #21834b;
    }

    .profile-status.inactive {
        background: #fdecec;
        color: #c0392b;
    }

    .profile-info-row {
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f5;
    }

    .profile-info-row:last-child {
        border-bottom: none;
    }

    .profile-info-label {
        color: #8490a0;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .profile-info-value {
        color: #263b53;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-note {
        color: #8995a5;
        font-size: 12px;
        margin-top: 7px;
    }

    @media (max-width: 576px) {
        .profile-header-card {
            padding: 20px;
            align-items: flex-start;
        }

        .profile-avatar {
            width: 58px;
            height: 58px;
            min-width: 58px;
            font-size: 24px;
        }

        .profile-card {
            padding: 18px;
        }
    }
</style>

<div class="profile-page">

    
    <div class="profile-heading">
        <h2>My Profile</h2>
        <p>Manage your personal information and account security.</p>
    </div>


    
    <div class="profile-header-card">

        <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div>
            <h3><?php echo e($user->name); ?></h3>

            <p><?php echo e($user->email); ?></p>

            <span class="profile-role">
                <i class="bi bi-shield-check me-1"></i>
                <?php echo e($roleLabel); ?> Account
            </span>
        </div>

    </div>


    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo e(session('success')); ?>


            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>


    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <strong><i class="bi bi-exclamation-circle me-2"></i>Please check the following:</strong>

            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>


    <div class="row">

        
        <div class="col-lg-7">

            
            <div class="profile-card">

                <div class="profile-card-title">

                    <div class="title-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h5>Personal Information</h5>
                        <small>Update your personal details.</small>
                    </div>

                </div>


                <form action="<?php echo e(route($profileRoute)); ?>" method="POST">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    
                    <div class="mb-3">

                        <label class="profile-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control profile-input"
                            value="<?php echo e(old('name', $user->name)); ?>"
                            placeholder="Enter your full name"
                            maxlength="255"
                            required
                        >

                    </div>


                    
                    <div class="mb-3">

                        <label class="profile-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control profile-input"
                            value="<?php echo e(old('email', $user->email)); ?>"
                            placeholder="Enter your email address"
                            maxlength="255"
                            required
                        >

                    </div>


                    
                    <div class="mb-4">

                        <label class="profile-label">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control profile-input"
                            value="<?php echo e(old('phone', $user->phone)); ?>"
                            placeholder="Enter your phone number"
                            maxlength="20"
                        >

                    </div>


                    <button type="submit" class="profile-save-btn">
                        <i class="bi bi-check2-circle me-1"></i>
                        Save Changes
                    </button>

                </form>

            </div>


            
            <div class="profile-card">

                <div class="profile-card-title">

                    <div class="title-icon">
                        <i class="bi bi-lock-fill"></i>
                    </div>

                    <div>
                        <h5>Change Password</h5>
                        <small>Keep your account secure.</small>
                    </div>

                </div>


                <form action="<?php echo e(route($passwordRoute)); ?>" method="POST">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    
                    <div class="mb-3">

                        <label class="profile-label">
                            Current Password
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control profile-input"
                            placeholder="Enter current password"
                            autocomplete="current-password"
                            required
                        >

                    </div>


                    
                    <div class="mb-3">

                        <label class="profile-label">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control profile-input"
                            placeholder="Enter new password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <div class="profile-note">
                            Password must contain at least 8 characters.
                        </div>

                    </div>


                    
                    <div class="mb-4">

                        <label class="profile-label">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control profile-input"
                            placeholder="Confirm new password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                    </div>


                    <button type="submit" class="profile-save-btn">
                        <i class="bi bi-shield-lock me-1"></i>
                        Update Password
                    </button>

                </form>

            </div>

        </div>


        
        <div class="col-lg-5">

            
            <div class="profile-card">

                <div class="profile-card-title">

                    <div class="title-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <div>
                        <h5>Account Information</h5>
                        <small>Your registered account details.</small>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-info-label">
                        Account ID
                    </div>

                    <div class="profile-info-value">
                        #<?php echo e($user->id); ?>

                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-info-label">
                        Account Role
                    </div>

                    <div class="profile-info-value">
                        <?php echo e($roleLabel); ?>

                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-info-label">
                        IC Number (Last 4 Digits)
                    </div>

                    <div class="profile-info-value">
                        <?php if($user->ic_last4): ?>
                            **** <?php echo e($user->ic_last4); ?>

                        <?php else: ?>
                            Not provided
                        <?php endif; ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-info-label">
                        Account Status
                    </div>

                    <div class="profile-info-value">

                        <?php if($isActive): ?>

                            <span class="profile-status active">
                                <i class="bi bi-check-circle-fill"></i>
                                Active
                            </span>

                        <?php else: ?>

                            <span class="profile-status inactive">
                                <i class="bi bi-x-circle-fill"></i>
                                Inactive
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-info-label">
                        Registered Date
                    </div>

                    <div class="profile-info-value">
                        <?php echo e($user->created_at?->format('d M Y') ?? 'N/A'); ?>

                    </div>

                </div>

            </div>


            
            <div class="profile-card">

                <div class="profile-card-title">

                    <div class="title-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <h5>Account Security</h5>
                        <small>Important account information.</small>
                    </div>

                </div>


                <div class="d-flex align-items-start gap-3 mb-3">

                    <i class="bi bi-lock-fill fs-4"
                       style="color: #294F78;"></i>

                    <div>
                        <div class="profile-info-value">
                            Password Protected
                        </div>

                        <div class="profile-note">
                            Your password is securely hashed and is not displayed.
                        </div>
                    </div>

                </div>


                <div class="d-flex align-items-start gap-3">

                    <i class="bi bi-person-check-fill fs-4"
                       style="color: #294F78;"></i>

                    <div>
                        <div class="profile-info-value">
                            Personal Account
                        </div>

                        <div class="profile-note">
                            You can only manage your own account information.
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/profile/index.blade.php ENDPATH**/ ?>