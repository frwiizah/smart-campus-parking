


<?php $__env->startSection('content'); ?>

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Parking Sessions</h3>
            <p class="text-muted mb-0">Monitor all campus parking activities.</p>
        </div>

        <a href="<?php echo e(route('admin.extensions.index')); ?>"
           class="btn btn-primary">
            <i class="bi bi-clock-history me-1"></i>
            Extension Requests
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Session ID</th>
                            <th>User / Guest</th>
                            <th>Parking Lot</th>
                            <th>Check-in</th>
                            <th>Expires</th>
                            <th>Check-out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>#<?php echo e($session->id); ?></td>

                                <td>
                                    <strong>
                                        <?php echo e($session->user?->name ?? $session->guest_name ?? 'Unknown'); ?>

                                    </strong>
                                    <div class="small text-muted">
                                        <?php echo e($session->user?->role ?? 'Guest'); ?>

                                    </div>
                                </td>

                                <td>
                                    <strong><?php echo e($session->parkingLot->lot_number); ?></strong>
                                    <div class="small text-muted">
                                        <?php echo e($session->parkingLot->zone->name); ?>

                                    </div>
                                </td>

                                <td><?php echo e($session->check_in_at->format('d M Y, h:i A')); ?></td>
                                <td><?php echo e($session->expires_at->format('d M Y, h:i A')); ?></td>

                                <td>
                                    <?php echo e($session->check_out_at?->format('d M Y, h:i A') ?? '-'); ?>

                                </td>

                                <td>
                                    <?php
                                        $statusClass = match($session->status) {
                                            'ACTIVE' => 'success',
                                            'EXPIRED' => 'danger',
                                            'COMPLETED' => 'primary',
                                            'CANCELLED' => 'secondary',
                                            default => 'secondary',
                                        };
                                    ?>

                                    <span class="badge bg-<?php echo e($statusClass); ?>">
                                        <?php echo e($session->status); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No parking sessions found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php echo e($sessions->links()); ?>


        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/admin/parking-sessions/index.blade.php ENDPATH**/ ?>