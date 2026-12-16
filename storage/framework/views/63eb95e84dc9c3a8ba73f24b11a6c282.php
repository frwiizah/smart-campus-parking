


<?php $__env->startSection('content'); ?>

<div class="container-fluid py-3">

    
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Parking Lot Management</h3>
            <p class="text-muted mb-0">Manage parking spaces, zones and availability.</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLotModal">
            <i class="bi bi-plus-lg me-1"></i> Add Parking Lot
        </button>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <?php
        $summaryCards = [
            ['label' => 'Total Lots', 'value' => $stats['total'], 'icon' => 'bi-grid', 'color' => 'primary'],
            ['label' => 'Available', 'value' => $stats['available'], 'icon' => 'bi-check-circle', 'color' => 'success'],
            ['label' => 'Occupied', 'value' => $stats['occupied'], 'icon' => 'bi-car-front', 'color' => 'danger'],
            ['label' => 'Pending Clearance', 'value' => $stats['pending'], 'icon' => 'bi-clock-history', 'color' => 'warning'],
            ['label' => 'Out of Service', 'value' => $stats['out_of_service'], 'icon' => 'bi-tools', 'color' => 'secondary'],
        ];
    ?>

    <div class="row g-3 mb-4">

        <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-4 col-xl">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small"><?php echo e($card['label']); ?></span>
                            <i class="bi <?php echo e($card['icon']); ?> text-<?php echo e($card['color']); ?> fs-5"></i>
                        </div>

                        <h3 class="fw-bold mb-0"><?php echo e($card['value']); ?></h3>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="<?php echo e(route('parking-lots.index')); ?>" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Search Lot Number</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Example: A-001"
                            value="<?php echo e(request('search')); ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Parking Zone</label>
                        <select name="zone" class="form-select">
                            <option value="">All Zones</option>

                            <?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($zone->id); ?>"
                                    <?php if(request('zone') == $zone->id): echo 'selected'; endif; ?>>
                                    <?php echo e($zone->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="AVAILABLE" <?php if(request('status') == 'AVAILABLE'): echo 'selected'; endif; ?>>Available</option>
                            <option value="OCCUPIED" <?php if(request('status') == 'OCCUPIED'): echo 'selected'; endif; ?>>Occupied</option>
                            <option value="PENDING_CLEAR" <?php if(request('status') == 'PENDING_CLEAR'): echo 'selected'; endif; ?>>Pending Clearance</option>
                            <option value="OUT_OF_SERVICE" <?php if(request('status') == 'OUT_OF_SERVICE'): echo 'selected'; endif; ?>>Out of Service</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i> Filter
                        </button>

                        <a href="<?php echo e(route('parking-lots.index')); ?>" class="btn btn-light border">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h5 class="fw-bold mb-1">Registered Parking Spaces</h5>
                    <p class="text-muted small mb-0">View and manage individual parking lots.</p>
                </div>

                <span class="badge bg-light text-dark border">
                    <?php echo e($lots->total()); ?> records
                </span>

            </div>
        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Lot Number</th>
                        <th>Parking Zone</th>
                        <th>Status</th>
                        <th>Reservation</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $lots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php
                            $statusDetails = [
                                'AVAILABLE' => ['label' => 'Available', 'class' => 'success'],
                                'OCCUPIED' => ['label' => 'Occupied', 'class' => 'danger'],
                                'PENDING_CLEAR' => ['label' => 'Pending Clearance', 'class' => 'warning'],
                                'OUT_OF_SERVICE' => ['label' => 'Out of Service', 'class' => 'secondary'],
                            ];

                            $status = $statusDetails[$lot->status] ?? [
                                'label' => $lot->status,
                                'class' => 'dark'
                            ];
                        ?>

                        <tr>

                            <td class="ps-4">
                                <div class="fw-bold"><?php echo e($lot->lot_number); ?></div>
                                <small class="text-muted">ID: <?php echo e($lot->id); ?></small>
                            </td>

                            <td>
                                <div class="fw-semibold"><?php echo e($lot->zone_name); ?></div>
                                <small class="text-muted"><?php echo e($lot->zone_code); ?></small>
                            </td>

                            <td>
                                <span class="badge rounded-pill bg-<?php echo e($status['class']); ?>-subtle text-<?php echo e($status['class']); ?> px-3 py-2">
                                    <?php echo e($status['label']); ?>

                                </span>
                            </td>

                            <td>
                                <?php if($lot->is_reserved): ?>
                                    <span class="badge bg-info-subtle text-info">Reserved</span>
                                    <small class="d-block text-muted">
                                        <?php echo e(ucfirst($lot->reserved_for_role ?? 'General')); ?>

                                    </small>
                                <?php else: ?>
                                    <span class="text-muted small">Not reserved</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-end pe-4">

                                <div class="d-inline-flex gap-1">

                                    
                                    <div class="dropdown">

                                        <button class="btn btn-sm btn-light border"
                                            data-bs-toggle="dropdown"
                                            title="Change status">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end p-2">

                                            <form action="<?php echo e(route('parking-lots.status', $lot->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <label class="form-label small fw-semibold">Change status</label>

                                                <select name="status" class="form-select form-select-sm mb-2">

                                                    <option value="AVAILABLE" <?php if($lot->status == 'AVAILABLE'): echo 'selected'; endif; ?>>Available</option>
                                                    <option value="OCCUPIED" <?php if($lot->status == 'OCCUPIED'): echo 'selected'; endif; ?>>Occupied</option>
                                                    <option value="PENDING_CLEAR" <?php if($lot->status == 'PENDING_CLEAR'): echo 'selected'; endif; ?>>Pending Clearance</option>
                                                    <option value="OUT_OF_SERVICE" <?php if($lot->status == 'OUT_OF_SERVICE'): echo 'selected'; endif; ?>>Out of Service</option>

                                                </select>

                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    Save Status
                                                </button>

                                            </form>

                                        </div>
                                    </div>

                                    
                                    <a href="<?php echo e(route('parking-lots.edit', $lot->id)); ?>"
                                        class="btn btn-sm btn-light border"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    
                                    <form action="<?php echo e(route('parking-lots.destroy', $lot->id)); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this parking lot?');">

                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit"
                                            class="btn btn-sm btn-light border text-danger"
                                            title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-car-front fs-1 text-muted"></i>
                                <h6 class="fw-bold mt-3">No parking lots found</h6>
                                <p class="text-muted small mb-0">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="card-body border-top">
            <?php echo e($lots->links()); ?>

        </div>

    </div>

</div>



<div class="modal fade" id="addLotModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <form action="<?php echo e(route('parking-lots.store')); ?>" method="POST">

                <?php echo csrf_field(); ?>

                <div class="modal-header">

                    <div>
                        <h5 class="modal-title fw-bold">Add Parking Lot</h5>
                        <small class="text-muted">Register a new parking space.</small>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Parking Zone</label>

                        <select name="parking_zone_id" class="form-select" required>
                            <option value="">Select a zone</option>

                            <?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($zone->id); ?>" <?php if(old('parking_zone_id') == $zone->id): echo 'selected'; endif; ?>>
                                    <?php echo e($zone->name); ?> (<?php echo e($zone->code); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lot Number</label>

                        <input
                            type="text"
                            name="lot_number"
                            class="form-control"
                            placeholder="Example: A-007"
                            value="<?php echo e(old('lot_number')); ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Initial Status</label>

                        <select name="status" class="form-select" required>
                            <option value="AVAILABLE" selected>Available</option>
                            <option value="OCCUPIED">Occupied</option>
                            <option value="PENDING_CLEAR">Pending Clearance</option>
                            <option value="OUT_OF_SERVICE">Out of Service</option>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_reserved"
                            value="1"
                            id="addReserved"
                        >

                        <label class="form-check-label fw-semibold" for="addReserved">
                            Reserve this parking lot
                        </label>
                    </div>

                    <div id="addReservedRole" class="mb-2" style="display:none;">
                        <label class="form-label fw-semibold">Reserved For</label>

                        <select name="reserved_for_role" class="form-select">
                            <option value="">General reservation</option>
                            <option value="student">Students</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Add Parking Lot
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
    const addReserved = document.getElementById('addReserved');
    const addReservedRole = document.getElementById('addReservedRole');

    if (addReserved && addReservedRole) {
        addReserved.addEventListener('change', function () {
            addReservedRole.style.display = this.checked ? 'block' : 'none';
        });
    }
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/parking-lots/index.blade.php ENDPATH**/ ?>