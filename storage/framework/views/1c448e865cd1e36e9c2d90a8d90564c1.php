


<?php $__env->startSection('title', 'Payment Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid py-3">

    
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Payment Management</h3>
        <p class="text-muted mb-0">
            Monitor parking compound payments and transaction records.
        </p>
    </div>


    
    <?php
        $totalPayments = $payments->total();

        $successfulPayments = \App\Models\Payment::where('status', 'SUCCESSFUL')->count();

        $pendingPayments = \App\Models\Payment::where('status', 'PENDING')->count();

        $failedPayments = \App\Models\Payment::where('status', 'FAILED')->count();
    ?>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Total Payment Records
                    </div>
                    <h3 class="fw-bold mb-0">
                        <?php echo e($totalPayments); ?>

                    </h3>
                    <i class="bi bi-receipt text-primary fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Successful Payments
                    </div>
                    <h3 class="fw-bold text-success mb-0">
                        <?php echo e($successfulPayments); ?>

                    </h3>
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Pending Payments
                    </div>
                    <h3 class="fw-bold text-warning mb-0">
                        <?php echo e($pendingPayments); ?>

                    </h3>
                    <i class="bi bi-clock-history text-warning fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Failed Payments
                    </div>
                    <h3 class="fw-bold text-danger mb-0">
                        <?php echo e($failedPayments); ?>

                    </h3>
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
            </div>
        </div>

    </div>


    
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-credit-card me-2 text-primary"></i>
                Payment Records
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>Compound ID</th>
                            <th>Owner</th>
                            <th>Parking Lot</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Transaction Reference</th>
                            <th>Payment Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <?php
                                $compound = $payment->compound;
                                $session = $compound?->parkingSession;

                                $statusClass = match($payment->status) {
                                    'SUCCESSFUL' => 'success',
                                    'PENDING' => 'warning',
                                    'FAILED' => 'danger',
                                    'REFUNDED' => 'secondary',
                                    default => 'secondary',
                                };

                                $methodName = match($payment->payment_method) {
                                    'ONLINE_BANKING' => 'Online Banking',
                                    'E_WALLET' => 'QR Payment',
                                    'CARD' => 'Card',
                                    'CASH' => 'Cash',
                                    default => str_replace('_', ' ', $payment->payment_method),
                                };
                            ?>

                            <tr>

                                <td>
                                    <strong>#<?php echo e($payment->id); ?></strong>
                                </td>

                                <td>
                                    <?php if($compound): ?>
                                        <span class="fw-semibold">
                                            #<?php echo e($compound->id); ?>

                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php echo e($session?->user?->name ?? 'Guest'); ?>

                                </td>

                                <td>
                                    <?php echo e($session?->parkingLot?->lot_number ?? '-'); ?>


                                    <div class="small text-muted">
                                        <?php echo e($session?->parkingLot?->zone?->name ?? '-'); ?>

                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        RM <?php echo e(number_format((float) $payment->amount, 2)); ?>

                                    </strong>
                                </td>

                                <td>
                                    <?php echo e($methodName); ?>

                                </td>

                                <td>
                                    <small>
                                        <?php echo e($payment->transaction_reference ?? '-'); ?>

                                    </small>
                                </td>

                                <td>
                                    <?php echo e($payment->paid_at?->format('d M Y, h:i A') ?? '-'); ?>

                                </td>

                                <td>
                                    <span class="badge bg-<?php echo e($statusClass); ?>">
                                        <?php echo e($payment->status); ?>

                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-credit-card fs-2 d-block mb-2"></i>

                                    No payment records available yet.

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                <?php echo e($payments->links()); ?>

            </div>

        </div>
    </div>


    
    <div class="alert alert-info mt-4 mb-0">

        <i class="bi bi-info-circle me-2"></i>

        Payment transactions displayed here are recorded by the
        Smart Campus Parking system. Demonstration payments do not
        represent actual money transfers.

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>