<div class="portal-welcome">
    <div>
        <span class="welcome-label">WELCOME BACK</span>
        <h2>Hello, <?php echo e($displayName); ?>!</h2>
        <p>Manage your parking session and find an available parking lot.</p>
    </div>

    <div class="role-pill">
        <i class="bi bi-person-circle"></i>
        <?php echo e(ucfirst($role)); ?> Access
    </div>
</div>


<div class="portal-summary-grid">

    <div class="portal-summary-card">
        <div class="summary-icon blue">
            <i class="bi bi-p-square-fill"></i>
        </div>
        <div>
            <span>Available Lots</span>
            <strong><?php echo e($availableLots->count()); ?></strong>
        </div>
    </div>

    <div class="portal-summary-card">
        <div class="summary-icon green">
            <i class="bi bi-car-front-fill"></i>
        </div>
        <div>
            <span>Your Parking Session</span>
            <strong><?php echo e($activeSession ? 'Active' : 'None'); ?></strong>
        </div>
    </div>

    <div class="portal-summary-card">
        <div class="summary-icon purple">
            <i class="bi bi-clock-history"></i>
        </div>
        <div>
            <span>Completed Sessions</span>
            <strong><?php echo e($history->count()); ?></strong>
        </div>
    </div>

</div>


<div class="portal-section" id="active-session">
    <div class="section-heading">
        <div>
            <h3><i class="bi bi-stopwatch me-2"></i>My Parking Session</h3>
            <p>Your current parking information.</p>
        </div>
    </div>

    <?php if($activeSession): ?>

        <?php
            $pendingExtension = $activeSession->extensions
                ->where('status', 'PENDING')
                ->isNotEmpty();
        ?>

        <div class="active-session-card">

            <div class="active-session-top">
                <div>
                    <span class="session-small-label">PARKING LOT</span>
                    <h2><?php echo e($activeSession->parkingLot->lot_number); ?></h2>
                    <p><?php echo e($activeSession->parkingLot->zone->name); ?></p>
                </div>

                <span class="session-status <?php echo e(strtolower($activeSession->status)); ?>">
                    <?php echo e($activeSession->status); ?>

                </span>
            </div>

            <div class="session-details-grid">
                <div>
                    <span>Check-in Time</span>
                    <strong><?php echo e($activeSession->check_in_at->format('d M Y, h:i A')); ?></strong>
                </div>

                <div>
                    <span>Expiry Time</span>
                    <strong><?php echo e($activeSession->expires_at->format('d M Y, h:i A')); ?></strong>
                </div>

                <div>
                    <span>Extension Used</span>
                    <strong><?php echo e($activeSession->total_extension_minutes); ?> minutes</strong>
                </div>
            </div>

            <div class="session-countdown-box">
                <span>TIME REMAINING</span>

                <div id="parking-countdown"
                     class="parking-countdown"
                     data-expires="<?php echo e($activeSession->expires_at->toIso8601String()); ?>">
                    --:--:--
                </div>

                <small id="countdown-message">
                    Your parking session is in progress.
                </small>
            </div>

            <?php if($pendingExtension): ?>
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Your extension request is waiting for Admin approval.
                </div>
            <?php elseif($activeSession->status === 'ACTIVE'): ?>
                <div class="extension-panel">
                    <h5>Request Additional Time</h5>
                    <p>Maximum extension allowance: 120 minutes in total.</p>

                    <form method="POST" action="<?php echo e($extensionRoute); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Additional Minutes</label>
                                <select name="requested_minutes" class="form-select" required>
                                    <option value="">Select duration</option>
                                    <option value="15">15 minutes</option>
                                    <option value="30">30 minutes</option>
                                    <option value="45">45 minutes</option>
                                    <option value="60">60 minutes</option>
                                    <option value="90">90 minutes</option>
                                    <option value="120">120 minutes</option>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Remarks (Optional)</label>
                                <input type="text"
                                       name="remarks"
                                       class="form-control"
                                       placeholder="Reason for extension">
                            </div>

                            <div class="col-md-3">
                                <button class="btn btn-primary w-100" type="submit">
                                    Request Extension
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e($checkoutRoute); ?>"
                  onsubmit="return confirm('Are you sure you want to check out?');"
                  class="mt-3">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Check Out
                </button>
            </form>

        </div>

    <?php else: ?>

        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-car-front"></i>
            </div>
            <h4>No Active Parking Session</h4>
            <p>Select an available parking lot below to start your parking session.</p>
            <a href="#parking-lots" class="btn btn-primary">
                Find Parking
            </a>
        </div>

    <?php endif; ?>
</div>


<div class="portal-section" id="parking-lots">

    <div class="section-heading">
        <div>
            <h3><i class="bi bi-p-square me-2"></i>Parking Availability</h3>
            <p>Select an available parking lot to begin.</p>
        </div>
    </div>

    <?php $__currentLoopData = $lots->groupBy(fn($lot) => $lot->zone->name); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zoneName => $zoneLots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="zone-group">
            <div class="zone-heading">
                <h4><?php echo e($zoneName); ?></h4>
                <span><?php echo e($zoneLots->count()); ?> parking lots</span>
            </div>

            <div class="parking-lot-grid">

                <?php $__currentLoopData = $zoneLots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $canUseLot = $availableLots->contains('id', $lot->id);
                        $isCurrentLot = $activeSession &&
                            $activeSession->parking_lot_id === $lot->id;
                    ?>

                    <div class="parking-lot-card
                        <?php echo e($lot->status === 'AVAILABLE' && $canUseLot ? 'lot-available' : 'lot-unavailable'); ?>

                        <?php echo e($isCurrentLot ? 'lot-current' : ''); ?>">

                        <div class="lot-card-top">
                            <i class="bi bi-p-square-fill"></i>

                            <span class="lot-status-badge <?php echo e(strtolower($lot->status)); ?>">
                                <?php echo e(str_replace('_', ' ', $lot->status)); ?>

                            </span>
                        </div>

                        <h5><?php echo e($lot->lot_number); ?></h5>

                        <p>
                            <?php if($lot->is_reserved): ?>
                                <i class="bi bi-lock-fill me-1"></i>
                                Reserved: <?php echo e(ucfirst($lot->reserved_for_role ?? 'Restricted')); ?>

                            <?php elseif($lot->reserved_for_role): ?>
                                <i class="bi bi-lock-fill me-1"></i>
                                <?php echo e(ucfirst($lot->reserved_for_role)); ?> only
                            <?php else: ?>
                                General parking
                            <?php endif; ?>
                        </p>

                        <?php if($isCurrentLot): ?>
                            <span class="current-lot-label">
                                Your current parking lot
                            </span>

                        <?php elseif($canUseLot && !$activeSession): ?>

                            <form method="POST" action="<?php echo e($startRoute); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="parking_lot_id" value="<?php echo e($lot->id); ?>">

                                <button type="submit"
                                        class="btn btn-primary btn-sm w-100"
                                        onclick="return confirm('Start parking at <?php echo e($lot->lot_number); ?>?')">
                                    Select This Lot
                                </button>
                            </form>

                        <?php elseif($lot->status === 'AVAILABLE' && !$canUseLot): ?>
                            <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                Restricted
                            </button>

                        <?php else: ?>
                            <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                Unavailable
                            </button>
                        <?php endif; ?>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="portal-section" id="parking-history">

    <div class="section-heading">
        <div>
            <h3><i class="bi bi-clock-history me-2"></i>Parking History</h3>
            <p>Your recent completed parking sessions.</p>
        </div>
    </div>

    <div class="table-responsive portal-table-wrapper">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Parking Lot</th>
                    <th>Zone</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-semibold"><?php echo e($item->parkingLot->lot_number); ?></td>
                        <td><?php echo e($item->parkingLot->zone->name); ?></td>
                        <td><?php echo e($item->check_in_at->format('d M Y, h:i A')); ?></td>
                        <td><?php echo e($item->check_out_at?->format('d M Y, h:i A') ?? '-'); ?></td>
                        <td>
                            <span class="session-status completed">
                                <?php echo e($item->status); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No parking history available.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const timer = document.getElementById('parking-countdown');

    if (!timer) {
        return;
    }

    const expiry = new Date(timer.dataset.expires).getTime();
    const message = document.getElementById('countdown-message');

    function updateCountdown() {
        const now = Date.now();
        const difference = expiry - now;

        if (difference <= 0) {
            timer.textContent = '00:00:00';
            timer.classList.add('countdown-expired');

            if (message) {
                message.textContent =
                    'Your parking time has ended. Please check out or wait for Admin review of an extension request.';
            }

            return;
        }

        const totalSeconds = Math.floor(difference / 1000);
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        timer.textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/parking/portal-dashboard.blade.php ENDPATH**/ ?>