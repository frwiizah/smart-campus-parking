


<?php $__env->startSection('title', 'CCTV Monitoring | Smart Campus Parking'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .cctv-page {
        color: #263445;
    }

    .cctv-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .cctv-live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #E8F7EE;
        color: #198754;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .cctv-live-dot {
        width: 8px;
        height: 8px;
        background: #198754;
        border-radius: 50%;
        animation: cctvPulse 1.5s infinite;
    }

    @keyframes cctvPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .3; }
    }

    .cctv-stat-card {
        background: #fff;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(20,43,74,.05);
        height: 100%;
    }

    .cctv-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .cctv-camera-card {
        background: #fff;
        border: 2px solid transparent;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: .2s;
        height: 100%;
    }

    .cctv-camera-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 18px rgba(20,43,74,.12);
    }

    .cctv-camera-card.selected {
        border-color: #294F78;
        box-shadow: 0 0 0 3px rgba(41,79,120,.10);
    }

    /* CAMERA SCREEN */
    .cctv-screen {
        position: relative;
        background: #101923;
        height: 190px;
        overflow: hidden;
    }

    .cctv-screen img {
        width: 100%;
        height: 190px;
        object-fit: cover;
        opacity: .85;
        display: block;
        filter: contrast(1.1) saturate(.65);
    }

    .cctv-screen::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0px,
            rgba(0,0,0,.08) 1px,
            transparent 3px
        );
    }

    /* MAINTENANCE SCREEN */
    .cctv-no-feed {
        height: 190px;
        background: linear-gradient(145deg, #101923, #263445);
        color: #AAB6C5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 8px;
    }

    .cctv-no-feed i {
        font-size: 35px;
        color: #E0A43B;
    }

    .cctv-no-feed strong {
        font-size: 11px;
        letter-spacing: 1px;
        color: #F3C36B;
    }

    .cctv-no-feed small {
        font-size: 10px;
        color: #AAB6C5;
    }

    .cctv-camera-label {
        position: absolute;
        z-index: 2;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,.65);
        color: #fff;
        padding: 5px 9px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
    }

    .cctv-recording {
        position: absolute;
        z-index: 2;
        top: 12px;
        right: 12px;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
        background: rgba(0,0,0,.65);
        padding: 5px 8px;
        border-radius: 4px;
    }

    .cctv-recording-dot {
        width: 7px;
        height: 7px;
        background: #dc3545;
        border-radius: 50%;
    }

    .cctv-timestamp {
        position: absolute;
        z-index: 2;
        bottom: 10px;
        left: 12px;
        color: #fff;
        font-size: 10px;
        font-family: monospace;
        background: rgba(0,0,0,.65);
        padding: 4px 7px;
        border-radius: 3px;
    }

    /* MAIN CAMERA VIEW */
    .cctv-main-screen {
        background: #101923;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        min-height: 400px;
    }

    .cctv-main-screen img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
        opacity: .85;
        filter: contrast(1.1) saturate(.65);
    }

    .cctv-main-no-feed {
        min-height: 400px;
        background: linear-gradient(145deg, #101923, #263445);
        color: #AAB6C5;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 12px;
    }

    .cctv-main-no-feed i {
        font-size: 65px;
        color: #E0A43B;
    }

    .cctv-main-no-feed h5 {
        color: #F3C36B;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .cctv-main-no-feed p {
        font-size: 13px;
        margin: 0;
    }

    .cctv-main-overlay {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0px,
            rgba(0,0,0,.08) 1px,
            transparent 3px
        );
    }

    .cctv-main-top {
        position: absolute;
        z-index: 2;
        top: 15px;
        left: 15px;
        right: 15px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cctv-main-bottom {
        position: absolute;
        z-index: 2;
        bottom: 15px;
        left: 15px;
        right: 15px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #fff;
        font-size: 12px;
        flex-wrap: wrap;
    }

    .cctv-overlay-label {
        background: rgba(0,0,0,.65);
        color: #fff;
        padding: 7px 11px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
    }

    .cctv-detail-card {
        background: #fff;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(20,43,74,.05);
    }

    .cctv-detail-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #EDF0F4;
        font-size: 13px;
    }

    .cctv-detail-row:last-child {
        border-bottom: 0;
    }

    .cctv-filter {
        max-width: 180px;
    }

    .cctv-empty {
        display: none;
        text-align: center;
        padding: 35px;
        color: #8995A5;
    }

    @media (max-width: 768px) {
        .cctv-main-screen img,
        .cctv-main-no-feed {
            height: 260px;
            min-height: 260px;
        }

        .cctv-screen,
        .cctv-screen img,
        .cctv-no-feed {
            height: 160px;
            min-height: 160px;
        }
    }
</style>


<div class="cctv-page">

    
    <div class="cctv-header">

        <div>
            <h4 class="fw-bold mb-1">CCTV Monitoring</h4>
            <p class="text-muted mb-0 small">
                Monitor and view simulated parking surveillance cameras.
            </p>
        </div>

        <div class="cctv-live-indicator">
            <span class="cctv-live-dot"></span>
            SIMULATION SYSTEM ONLINE
        </div>

    </div>


    
    <?php
        $onlineCameras = collect($cameras)
            ->where('status', 'ONLINE')
            ->count();

        $maintenanceCameras = collect($cameras)
            ->where('status', 'MAINTENANCE')
            ->count();

        $totalCameras = count($cameras);
    ?>

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-4">
            <div class="card cctv-stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="cctv-stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-camera-video-fill"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Total Cameras</p>
                        <h4 class="fw-bold mb-0"><?php echo e($totalCameras); ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="card cctv-stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="cctv-stat-icon bg-success-subtle text-success">
                        <i class="bi bi-wifi"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Online Cameras</p>
                        <h4 class="fw-bold text-success mb-0">
                            <?php echo e($onlineCameras); ?>

                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="card cctv-stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="cctv-stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Maintenance</p>
                        <h4 class="fw-bold text-warning mb-0">
                            <?php echo e($maintenanceCameras); ?>

                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>


    
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 px-4 pt-4">

            <h5 class="fw-bold mb-1">
                <i class="bi bi-display me-2 text-primary"></i>
                Selected Camera View
            </h5>

            <p class="text-muted small mb-0">
                Select a camera below to view its monitoring preview.
            </p>

        </div>

        <div class="card-body p-4">

            <div class="cctv-main-screen">

                
                <img id="mainCameraImage"
                     src="https://images.unsplash.com/photo-1590674899484-d5640e854abe?w=1200"
                     alt="Simulated CCTV parking preview">

                
                <div class="cctv-main-no-feed" id="mainCameraNoFeed">

                    <i class="bi bi-camera-video-off"></i>

                    <h5>CAMERA UNDER MAINTENANCE</h5>

                    <p>
                        This camera feed is temporarily unavailable.
                    </p>

                    <span class="badge bg-warning text-dark">
                        MAINTENANCE
                    </span>

                </div>

                <div class="cctv-main-overlay" id="mainCameraOverlay"></div>

                <div class="cctv-main-top">

                    <span class="cctv-overlay-label" id="mainCameraId">
                        CAM-001
                    </span>

                    <span class="cctv-overlay-label" id="mainCameraFeedStatus">
                        <span class="cctv-recording-dot d-inline-block me-1"></span>
                        SIMULATED FEED
                    </span>

                </div>

                <div class="cctv-main-bottom">

                    <span class="cctv-overlay-label" id="mainCameraName">
                        Main Parking Area
                    </span>

                    <span class="cctv-overlay-label" id="mainCameraTime">
                        --/--/---- --:--:--
                    </span>

                </div>

            </div>

            <div class="alert alert-info small mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                This is a simulated CCTV monitoring system for demonstration
                purposes. No actual camera connection or recording is available.
            </div>

        </div>

    </div>


    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

        <div>
            <h5 class="fw-bold mb-1">Camera List</h5>
            <p class="text-muted small mb-0">
                Available surveillance camera locations.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <input type="text"
                   id="cameraSearch"
                   class="form-control form-control-sm"
                   placeholder="Search camera..."
                   style="width: 170px;">

            <select id="cameraFilter"
                    class="form-select form-select-sm cctv-filter">

                <option value="ALL">All Cameras</option>
                <option value="ONLINE">Online</option>
                <option value="MAINTENANCE">Maintenance</option>

            </select>

        </div>

    </div>


    
    <div class="row g-3" id="cameraContainer">

        <?php $__currentLoopData = $cameras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $camera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <?php
                $images = [
                    'https://images.unsplash.com/photo-1590674899484-d5640e854abe?w=900',
                    'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?w=900',
                    'https://images.unsplash.com/photo-1573348722427-f1d6819fdf98?w=900',
                ];

                $image = $images[$index % count($images)];
            ?>

            <div class="col-md-6 col-xl-3 camera-item"
                 data-name="<?php echo e(strtolower($camera['name'])); ?>"
                 data-id="<?php echo e(strtolower($camera['id'])); ?>"
                 data-zone="<?php echo e(strtolower($camera['zone'])); ?>"
                 data-status="<?php echo e($camera['status']); ?>">

                <div class="cctv-camera-card <?php echo e($index === 0 ? 'selected' : ''); ?>"
                     onclick="selectCamera(this)">

                    <div class="cctv-screen">

                        
                        <?php if($camera['status'] === 'ONLINE'): ?>

                            <img src="<?php echo e($image); ?>"
                                 alt="<?php echo e($camera['name']); ?>"
                                 loading="lazy">

                        <?php else: ?>

                            
                            <div class="cctv-no-feed">

                                <i class="bi bi-tools"></i>

                                <strong>UNDER MAINTENANCE</strong>

                                <small>Camera feed unavailable</small>

                            </div>

                        <?php endif; ?>


                        <span class="cctv-camera-label">
                            <?php echo e($camera['id']); ?>

                        </span>

                        <?php if($camera['status'] === 'ONLINE'): ?>

                            <span class="cctv-recording">
                                <span class="cctv-recording-dot"></span>
                                SIMULATED
                            </span>

                            <span class="cctv-timestamp camera-timestamp">
                                Loading...
                            </span>

                        <?php else: ?>

                            <span class="cctv-recording">
                                <i class="bi bi-tools"></i>
                                SERVICE
                            </span>

                        <?php endif; ?>

                    </div>


                    
                    <div class="p-3">

                        <div class="d-flex justify-content-between align-items-start gap-2">

                            <div>
                                <h6 class="fw-bold mb-1">
                                    <?php echo e($camera['name']); ?>

                                </h6>

                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?php echo e($camera['zone']); ?>

                                </small>
                            </div>

                            <?php if($camera['status'] === 'ONLINE'): ?>

                                <span class="badge bg-success-subtle text-success">
                                    Online
                                </span>

                            <?php else: ?>

                                <span class="badge bg-warning-subtle text-warning">
                                    Maintenance
                                </span>

                            <?php endif; ?>

                        </div>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary w-100 mt-3"
                                onclick="event.stopPropagation(); selectCamera(this.closest('.cctv-camera-card'))">

                            <i class="bi bi-eye me-1"></i>
                            View Camera

                        </button>

                    </div>


                    
                    <div class="d-none camera-data"
                         data-id="<?php echo e($camera['id']); ?>"
                         data-name="<?php echo e($camera['name']); ?>"
                         data-zone="<?php echo e($camera['zone']); ?>"
                         data-status="<?php echo e($camera['status']); ?>"
                         data-image="<?php echo e($camera['status'] === 'ONLINE' ? $image : ''); ?>">
                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>


    <div class="cctv-empty" id="cameraEmpty">

        <i class="bi bi-camera-video-off fs-1 d-block mb-2"></i>

        No cameras found.

    </div>


    
    <div class="card cctv-detail-card mt-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                Selected Camera Information
            </h5>

            <div class="row">

                <div class="col-md-6">

                    <div class="cctv-detail-row">
                        <span class="text-muted">Camera ID</span>
                        <strong id="detailCameraId">CAM-001</strong>
                    </div>

                    <div class="cctv-detail-row">
                        <span class="text-muted">Camera Name</span>
                        <strong id="detailCameraName">Main Parking Area</strong>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="cctv-detail-row">
                        <span class="text-muted">Location</span>
                        <strong id="detailCameraZone">Zone A</strong>
                    </div>

                    <div class="cctv-detail-row">
                        <span class="text-muted">Camera Status</span>
                        <strong id="detailCameraStatus" class="text-success">
                            ONLINE
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('cameraSearch');
    const filterSelect = document.getElementById('cameraFilter');
    const cameraItems = document.querySelectorAll('.camera-item');
    const emptyMessage = document.getElementById('cameraEmpty');

    // LIVE TIMESTAMP
    function updateCameraTime() {

        const now = new Date();

        const formatted = now.toLocaleString('en-MY', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        document.getElementById('mainCameraTime').textContent = formatted;

        document.querySelectorAll('.camera-timestamp').forEach(function (element) {
            element.textContent = formatted;
        });
    }

    updateCameraTime();

    setInterval(updateCameraTime, 1000);


    // SEARCH AND FILTER CAMERAS
    function filterCameras() {

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = filterSelect.value;

        let visibleCount = 0;

        cameraItems.forEach(function (item) {

            const name = item.dataset.name;
            const id = item.dataset.id;
            const zone = item.dataset.zone;
            const status = item.dataset.status;

            const matchesSearch =
                name.includes(keyword) ||
                id.includes(keyword) ||
                zone.includes(keyword);

            const matchesStatus =
                selectedStatus === 'ALL' ||
                status === selectedStatus;

            if (matchesSearch && matchesStatus) {

                item.style.display = '';
                visibleCount++;

            } else {

                item.style.display = 'none';

            }

        });

        emptyMessage.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterCameras);

    filterSelect.addEventListener('change', filterCameras);


    // SELECT FIRST CAMERA
    const firstCamera = document.querySelector(
        '.camera-item .cctv-camera-card'
    );

    if (firstCamera) {
        updateCameraDetails(firstCamera);
    }

});


// SELECT CAMERA
function selectCamera(card) {

    if (!card) return;

    document.querySelectorAll('.cctv-camera-card').forEach(function (camera) {
        camera.classList.remove('selected');
    });

    card.classList.add('selected');

    updateCameraDetails(card);

}


// UPDATE CAMERA DETAILS AND MAIN PREVIEW
function updateCameraDetails(card) {

    const data = card.querySelector('.camera-data');

    if (!data) return;

    const cameraId = data.dataset.id;
    const cameraName = data.dataset.name;
    const cameraZone = data.dataset.zone;
    const cameraStatus = data.dataset.status;
    const cameraImage = data.dataset.image;

    const mainImage = document.getElementById('mainCameraImage');
    const noFeed = document.getElementById('mainCameraNoFeed');
    const overlay = document.getElementById('mainCameraOverlay');

    const feedStatus = document.getElementById('mainCameraFeedStatus');

    // UPDATE CAMERA INFORMATION
    document.getElementById('mainCameraId').textContent = cameraId;
    document.getElementById('mainCameraName').textContent = cameraName;

    document.getElementById('detailCameraId').textContent = cameraId;
    document.getElementById('detailCameraName').textContent = cameraName;
    document.getElementById('detailCameraZone').textContent = cameraZone;

    // UPDATE STATUS
    const statusElement = document.getElementById('detailCameraStatus');

    statusElement.textContent = cameraStatus;

    statusElement.className = cameraStatus === 'ONLINE'
        ? 'text-success'
        : 'text-warning';


    // ONLINE CAMERA: SHOW SIMULATED IMAGE
    if (cameraStatus === 'ONLINE' && cameraImage) {

        mainImage.src = cameraImage;

        mainImage.style.display = 'block';
        noFeed.style.display = 'none';
        overlay.style.display = 'block';

        feedStatus.innerHTML =
            '<span class="cctv-recording-dot d-inline-block me-1"></span> SIMULATED FEED';

    }

    // MAINTENANCE CAMERA: HIDE IMAGE
    else {

        mainImage.style.display = 'none';
        noFeed.style.display = 'flex';
        overlay.style.display = 'none';

        feedStatus.innerHTML =
            '<i class="bi bi-tools me-1"></i> UNDER MAINTENANCE';

    }

}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/admin/cctv/index.blade.php ENDPATH**/ ?>