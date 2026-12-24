


<?php $__env->startSection('title', 'My Payments | Smart Campus Parking'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $displayName = auth()->user()->name;
    $role = auth()->user()->role;

    $dashboardRoute = route('user.dashboard');
    $logoutRoute = route('logout');

    $pendingCompounds = $compounds->getCollection()
        ->whereIn('status', ['PENDING', 'ISSUED']);

    $paidCompounds = $compounds->getCollection()
        ->where('status', 'PAID');

    $outstandingAmount = $pendingCompounds->sum('total_amount');
    $paidAmount = $paidCompounds->sum('total_amount');
?>

<style>
    .payment-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
    }

    .payment-welcome h2 {
        font-size: 25px;
        font-weight: 750;
        color: #142B4A;
        margin: 8px 0;
    }

    .payment-welcome p {
        color: #8290A1;
        font-size: 13px;
        margin: 0;
    }

    .payment-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        color: #7890AA;
    }

    .payment-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
        margin-bottom: 30px;
    }

    .payment-summary-card {
        background: #fff;
        border: 1px solid #E8ECF2;
        border-radius: 13px;
        padding: 21px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .payment-summary-icon {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .payment-summary-icon.orange {
        background: #FFF1DD;
        color: #D98B24;
    }

    .payment-summary-icon.green {
        background: #E4F5EB;
        color: #29945B;
    }

    .payment-summary-icon.blue {
        background: #E6EFFB;
        color: #3569A5;
    }

    .payment-summary-card span {
        display: block;
        color: #8290A1;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .payment-summary-card strong {
        display: block;
        color: #142B4A;
        font-size: 20px;
        font-weight: 750;
    }

    .payment-section {
        background: #fff;
        border: 1px solid #E8ECF2;
        border-radius: 13px;
        padding: 23px;
        margin-bottom: 25px;
    }

    .payment-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .payment-section-heading h3 {
        font-size: 17px;
        font-weight: 700;
        color: #142B4A;
        margin: 0 0 5px;
    }

    .payment-section-heading p {
        font-size: 12px;
        color: #8995A5;
        margin: 0;
    }

    .compound-card {
        border: 1px solid #E6EAF0;
        border-radius: 11px;
        padding: 19px;
        margin-bottom: 15px;
    }

    .compound-card:last-child {
        margin-bottom: 0;
    }

    .compound-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 17px;
    }

    .compound-card-top h4 {
        color: #142B4A;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .compound-card-top p {
        color: #8995A5;
        font-size: 11px;
        margin: 0;
    }

    .compound-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .compound-status.pending,
    .compound-status.issued {
        background: #FFF2D9;
        color: #B77A1D;
    }

    .compound-status.paid {
        background: #E2F5E9;
        color: #27834E;
    }

    .compound-status.disputed {
        background: #FCE8E8;
        color: #C04444;
    }

    .compound-details {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        padding: 15px 0;
        border-top: 1px solid #EDF0F4;
        border-bottom: 1px solid #EDF0F4;
    }

    .compound-details span {
        display: block;
        color: #8995A5;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .compound-details strong {
        color: #33465B;
        font-size: 12px;
        font-weight: 650;
    }

    .compound-payment-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 17px;
    }

    .compound-amount span {
        display: block;
        color: #8995A5;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .compound-amount strong {
        color: #142B4A;
        font-size: 21px;
        font-weight: 750;
    }

    .payment-method-box {
        background: #F7F9FC;
        border: 1px solid #E8ECF2;
        border-radius: 9px;
        padding: 15px;
        margin-top: 17px;
    }

    .payment-method-box h6 {
        color: #263D57;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .payment-method-option {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #E4E9F0;
        border-radius: 8px;
        padding: 11px;
        margin-bottom: 9px;
        cursor: pointer;
    }

    .payment-method-option:last-child {
        margin-bottom: 0;
    }

    .payment-method-option input {
        accent-color: #244B76;
    }

    .payment-method-option i {
        font-size: 19px;
        color: #3569A5;
    }

    .payment-method-option strong {
        display: block;
        font-size: 11px;
        color: #263D57;
    }

    .payment-method-option small {
        display: block;
        font-size: 10px;
        color: #8995A5;
    }

    .payment-demo-note {
        font-size: 10px;
        color: #8995A5;
        margin-top: 12px;
        margin-bottom: 0;
    }

    .payment-history-table th {
        background: #F7F9FC;
        color: #718096;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 13px;
        white-space: nowrap;
    }

    .payment-history-table td {
        color: #43546A;
        font-size: 11px;
        padding: 14px 13px;
        vertical-align: middle;
    }

    .empty-payment {
        text-align: center;
        padding: 40px 15px;
    }

    .empty-payment i {
        font-size: 40px;
        color: #A9B8C9;
    }

    .empty-payment h5 {
        color: #33465B;
        font-size: 15px;
        font-weight: 700;
        margin-top: 13px;
    }

    .empty-payment p {
        color: #8995A5;
        font-size: 12px;
    }

    .demo-banner {
        background: #EDF4FC;
        border: 1px solid #D7E5F5;
        color: #345779;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 11px;
        margin-bottom: 22px;
    }

    @media (max-width: 768px) {
        .payment-summary-grid {
            grid-template-columns: 1fr;
        }

        .payment-welcome {
            align-items: flex-start;
            flex-direction: column;
        }

        .compound-details {
            grid-template-columns: 1fr 1fr;
        }

        .compound-payment-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .compound-payment-bottom form {
            width: 100%;
        }

        .compound-payment-bottom button {
            width: 100%;
        }
    }
</style>


<div class="payment-welcome">
    <div>
        <span class="payment-label">PAYMENT CENTRE</span>
        <h2>My Payments</h2>
        <p>View your parking compounds and manage outstanding payments.</p>
    </div>

    <a href="<?php echo e($dashboardRoute); ?>" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Dashboard
    </a>
</div>


<div class="demo-banner">
    <i class="bi bi-info-circle-fill me-2"></i>
    <strong>Demonstration Payment System:</strong>
    Online Banking and QR Payment are simulated for project demonstration.
    No actual money will be transferred.
</div>


<div class="payment-summary-grid">

    <div class="payment-summary-card">
        <div class="payment-summary-icon orange">
            <i class="bi bi-hourglass-split"></i>
        </div>

        <div>
            <span>Outstanding Amount (Current Page)</span>
            <strong>RM <?php echo e(number_format($outstandingAmount, 2)); ?></strong>
        </div>
    </div>

    <div class="payment-summary-card">
        <div class="payment-summary-icon green">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <div>
            <span>Paid Amount (Current Page)</span>
            <strong>RM <?php echo e(number_format($paidAmount, 2)); ?></strong>
        </div>
    </div>

    <div class="payment-summary-card">
        <div class="payment-summary-icon blue">
            <i class="bi bi-receipt"></i>
        </div>

        <div>
            <span>Total Compounds (Current Page)</span>
            <strong><?php echo e($compounds->count()); ?></strong>
        </div>
    </div>

</div>


<div class="payment-section">

    <div class="payment-section-heading">
        <div>
            <h3>
                <i class="bi bi-exclamation-circle me-2"></i>
                Outstanding Payments
            </h3>
            <p>Compounds that require your payment.</p>
        </div>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $pendingCompounds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compound): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <?php
            $session = $compound->parkingSession;
            $lot = $session?->parkingLot;
            $latestPayment = $compound->payments->first();
        ?>

        <div class="compound-card">

            <div class="compound-card-top">
                <div>
                    <h4>
                        <i class="bi bi-receipt-cutoff me-2"></i>
                        Compound #<?php echo e($compound->id); ?>

                    </h4>

                    <p>
                        Issued:
                        <?php echo e($compound->issued_at?->format('d M Y, h:i A') ?? $compound->created_at?->format('d M Y, h:i A') ?? '-'); ?>

                    </p>
                </div>

                <span class="compound-status <?php echo e(strtolower($compound->status)); ?>">
                    <?php echo e($compound->status); ?>

                </span>
            </div>

            <div class="compound-details">

                <div>
                    <span>Parking Lot</span>
                    <strong><?php echo e($lot?->lot_number ?? '-'); ?></strong>
                </div>

                <div>
                    <span>Parking Zone</span>
                    <strong><?php echo e($lot?->zone?->name ?? '-'); ?></strong>
                </div>

                <div>
                    <span>Parking Session</span>
                    <strong>#<?php echo e($session?->id ?? '-'); ?></strong>
                </div>

            </div>

            <div class="compound-details border-top-0">
                <div>
                    <span>Initial Fee</span>
                    <strong>RM <?php echo e(number_format((float) $compound->initial_fee, 2)); ?></strong>
                </div>

                <div>
                    <span>Additional Fee</span>
                    <strong>RM <?php echo e(number_format((float) $compound->additional_fee, 2)); ?></strong>
                </div>

                <div>
                    <span>Reason</span>
                    <strong><?php echo e($compound->reason ?: 'Parking violation'); ?></strong>
                </div>
            </div>

            <div class="compound-payment-bottom">

                <div class="compound-amount">
                    <span>Total Amount Due</span>
                    <strong>RM <?php echo e(number_format((float) $compound->total_amount, 2)); ?></strong>
                </div>

            </div>

            <div class="payment-method-box">

                <h6>
                    <i class="bi bi-wallet2 me-2"></i>
                    Select Payment Method
                </h6>

                <form method="POST"
                      action="<?php echo e(route('user.payments.pay', $compound->id)); ?>"
                      onsubmit="return confirm('Proceed with this demonstration payment?');">

                    <?php echo csrf_field(); ?>

                    <label class="payment-method-option">
                        <input type="radio"
                               name="payment_method"
                               value="ONLINE_BANKING"
                               required
                               <?php echo e(old('payment_method') === 'ONLINE_BANKING' ? 'checked' : ''); ?>>

                        <i class="bi bi-bank"></i>

                        <span>
                            <strong>Online Banking</strong>
                            <small>Simulated online banking payment</small>
                        </span>
                    </label>

                    <label class="payment-method-option">
                        <input type="radio"
                               name="payment_method"
                               value="E_WALLET"
                               required
                               <?php echo e(old('payment_method') === 'E_WALLET' ? 'checked' : ''); ?>>

                        <i class="bi bi-qr-code-scan"></i>

                        <span>
                            <strong>QR Payment</strong>
                            <small>Simulated QR / E-Wallet payment</small>
                        </span>
                    </label>

                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        <i class="bi bi-shield-check me-2"></i>
                        Pay Now - RM <?php echo e(number_format((float) $compound->total_amount, 2)); ?>

                    </button>

                </form>

                <p class="payment-demo-note">
                    <i class="bi bi-info-circle me-1"></i>
                    This demonstration records a successful payment without connecting to a real payment gateway.
                </p>

            </div>

            <?php if($latestPayment && $latestPayment->status !== 'SUCCESSFUL'): ?>
                <p class="text-muted small mt-3 mb-0">
                    Previous payment attempt:
                    <?php echo e($latestPayment->status); ?>

                </p>
            <?php endif; ?>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="empty-payment">
            <i class="bi bi-check2-circle"></i>
            <h5>No Outstanding Payments</h5>
            <p>You currently have no compounds requiring payment.</p>
        </div>

    <?php endif; ?>

</div>


<div class="payment-section">

    <div class="payment-section-heading">
        <div>
            <h3>
                <i class="bi bi-clock-history me-2"></i>
                Payment History
            </h3>
            <p>Your previous compound payment records.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table payment-history-table align-middle">

            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Compound ID</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Transaction Reference</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php
                    $hasPaymentRecords = false;
                ?>

                <?php $__currentLoopData = $compounds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compound): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php $__currentLoopData = $compound->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $hasPaymentRecords = true;
                        ?>

                        <tr>
                            <td class="fw-semibold">#<?php echo e($payment->id); ?></td>

                            <td>#<?php echo e($compound->id); ?></td>

                            <td class="fw-semibold">
                                RM <?php echo e(number_format((float) $payment->amount, 2)); ?>

                            </td>

                            <td>
                                <?php if($payment->payment_method === 'ONLINE_BANKING'): ?>
                                    <i class="bi bi-bank me-1"></i>
                                    Online Banking
                                <?php elseif($payment->payment_method === 'E_WALLET'): ?>
                                    <i class="bi bi-qr-code me-1"></i>
                                    QR Payment
                                <?php else: ?>
                                    <?php echo e(str_replace('_', ' ', $payment->payment_method)); ?>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php echo e($payment->transaction_reference ?? '-'); ?>

                            </td>

                            <td>
                                <?php echo e($payment->paid_at?->format('d M Y, h:i A') ?? '-'); ?>

                            </td>

                            <td>
                                <span class="compound-status <?php echo e(strtolower($payment->status)); ?>">
                                    <?php echo e($payment->status); ?>

                                </span>
                            </td>
                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if(!$hasPaymentRecords): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No payment records available yet.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<div class="d-flex justify-content-end mt-3">
    <?php echo e($compounds->links()); ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/user/payments/index.blade.php ENDPATH**/ ?>