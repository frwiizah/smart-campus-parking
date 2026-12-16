


<?php $__env->startSection('title', 'Admin Dashboard | Smart Campus Parking'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-4">
    <h4 class="fw-bold mb-1">Admin Dashboard</h4>
    <p class="text-muted mb-0">
        Overview of Smart Campus Parking Management System.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Total Parking Lots</p>
                <h3 class="fw-bold mb-0"><?php echo e($totalLots); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Available Lots</p>
                <h3 class="fw-bold text-success mb-0"><?php echo e($availableLots); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Occupied Lots</p>
                <h3 class="fw-bold text-primary mb-0"><?php echo e($occupiedLots); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Pending Clearance</p>
                <h3 class="fw-bold text-warning mb-0"><?php echo e($pendingLots); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Out of Service</p>
                <h3 class="fw-bold text-danger mb-0"><?php echo e($outOfServiceLots); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Active Parking Sessions</p>
                <h3 class="fw-bold mb-0"><?php echo e($activeSessions); ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Pending Extensions</p>
                <h3 class="fw-bold text-warning mb-0"><?php echo e($pendingExtensions); ?></h3>
            </div>
        </div>
    </div>

</div>


<div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="fw-bold mb-1">Parking Zone Overview</h5>
        <p class="text-muted small mb-0">
            Parking availability by zone.
        </p>
    </div>

    <div class="card-body px-4">

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Zone</th>
                        <th>Total Lots</th>
                        <th>Available</th>
                        <th>Occupied</th>
                        <th>Pending</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($zone->name); ?></div>
                                <small class="text-muted"><?php echo e($zone->code); ?></small>
                            </td>

                            <td><?php echo e($zone->total_lots); ?></td>

                            <td class="text-success fw-semibold">
                                <?php echo e($zone->available_lots ?? 0); ?>

                            </td>

                            <td class="text-primary fw-semibold">
                                <?php echo e($zone->occupied_lots ?? 0); ?>

                            </td>

                            <td class="text-warning fw-semibold">
                                <?php echo e($zone->pending_lots ?? 0); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No parking zones available.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>


<div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="fw-bold mb-1">Recent Parking Sessions</h5>
        <p class="text-muted small mb-0">
            Latest parking activity in the system.
        </p>
    </div>

    <div class="card-body px-4">

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Session ID</th>
                        <th>User</th>
                        <th>Parking Zone</th>
                        <th>Parking Lot</th>
                        <th>Check-in</th>
                        <th>Expiry</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>#<?php echo e($session->id); ?></td>

                            <td><?php echo e($session->user_name); ?></td>

                            <td><?php echo e($session->zone_name); ?></td>

                            <td><?php echo e($session->lot_number); ?></td>

                            <td>
                                <?php echo e(\Carbon\Carbon::parse($session->check_in_at)->format('d M Y, h:i A')); ?>

                            </td>

                            <td>
                                <?php echo e(\Carbon\Carbon::parse($session->expires_at)->format('d M Y, h:i A')); ?>

                            </td>

                            <td>
                                <?php if($session->status === 'ACTIVE'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php elseif($session->status === 'COMPLETED'): ?>
                                    <span class="badge bg-primary">Completed</span>
                                <?php elseif($session->status === 'EXPIRED'): ?>
                                    <span class="badge bg-warning text-dark">Expired</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <?php echo e(ucfirst(strtolower($session->status))); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No parking sessions recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

        <div class="text-end mt-3">
            <a href="<?php echo e(route('admin.parking-sessions.index')); ?>"
               class="btn btn-sm btn-outline-primary">
                View All Parking Sessions
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/dashboard.blade.php ENDPATH**/ ?>