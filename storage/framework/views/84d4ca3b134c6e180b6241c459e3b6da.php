


<?php $__env->startSection('title', 'User Dashboard | Smart Campus Parking'); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $isGuest = false;

        $displayName = auth()->user()->name;
        $role = auth()->user()->role;

        $dashboardRoute = route('user.dashboard');
        $startRoute = route('user.parking.start');
        $checkoutRoute = route('user.parking.checkout');
        $extensionRoute = route('user.parking.extension');
        $logoutRoute = route('logout');
    ?>

    <?php echo $__env->make('parking.portal-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/user/dashboard.blade.php ENDPATH**/ ?>