
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'Smart Campus Parking'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        body {
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-width: 255px;
            background: #142B4A;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 25px 17px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 12px 30px;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: .2px;
        }

        .sidebar-brand i {
            font-size: 30px;
            color: #8DB9F0;
        }

        .sidebar-heading {
            color: #91A5BD;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 22px 12px 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #C4D0DF;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-link.active {
            background: #294F78;
            color: #fff;
            font-weight: 600;
        }

        .sidebar-link.disabled {
            opacity: .55;
            cursor: default;
        }

        .sidebar-link:hover:not(.disabled) {
            background: #294F78;
            color: #fff;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            color: #AFC4DD;
        }

        /* SIDEBAR BOTTOM */
        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            background: transparent;
            color: #F5B9B9;
            font-size: 13px;
            text-align: left;
            transition: .2s;
        }

        .sidebar-logout:hover {
            background: rgba(255,255,255,.1);
        }

        .sidebar-footer {
            color: #91A5BD;
            font-size: 10px;
            margin-top: 22px;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* TOPBAR */
        .topbar {
            min-height: 82px;
            background: #fff;
            border-bottom: 1px solid #E8ECF2;
            padding: 15px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar h6 {
            color: #263445;
            font-size: 15px;
        }

        .topbar small {
            font-size: 11px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-avatar {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #E5EDF7;
            color: #244B76;
            font-weight: 700;
        }

        .user-role {
            font-size: 10px;
            color: #8995A5;
            text-transform: capitalize;
        }

        /* PAGE CONTENT */
        .page-content {
            padding: 30px 32px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .app-wrapper {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 15px;
            }

            .sidebar-menu {
                display: none;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .sidebar-footer {
                display: none;
            }

            .topbar {
                padding: 15px;
            }

            .page-content {
                padding: 20px 15px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

<div class="app-wrapper">

    
    <aside class="sidebar">

        
        <div class="sidebar-brand">
            <i class="bi bi-car-front-fill"></i>

            <span>
                Smart Campus<br>
                Parking
            </span>
        </div>

        <div class="sidebar-menu">

            <?php if(auth()->user()->role === 'admin'): ?>

                
                <p class="sidebar-heading">MAIN MENU</p>

                
                <a href="<?php echo e(route('dashboard')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                
                <a href="<?php echo e(route('parking-lots.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('parking-lots.*') ? 'active' : ''); ?>">
                    <i class="bi bi-p-square"></i>
                    <span>Parking Spaces</span>
                </a>

                
                <a href="<?php echo e(route('admin.parking-sessions.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.parking-sessions.*') ? 'active' : ''); ?>">
                    <i class="bi bi-car-front-fill"></i>
                    <span>Parking Sessions</span>
                </a>

                
                <a href="<?php echo e(route('admin.extensions.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.extensions.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Extension Requests</span>
                </a>

                
                <a href="<?php echo e(route('admin.cctv.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.cctv.*') ? 'active' : ''); ?>">
                    <i class="bi bi-camera-video"></i>
                    <span>CCTV Monitoring</span>
                </a>

                
                <a href="<?php echo e(route('admin.compounds.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.compounds.*') ? 'active' : ''); ?>">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Compounds</span>
                </a>

                
                <a href="<?php echo e(route('admin.payments.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.payments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>

                
                <p class="sidebar-heading">MANAGEMENT</p>

                
                <a href="<?php echo e(route('admin.users.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people"></i>
                    <span>User Management</span>
                </a>

                
                <a href="<?php echo e(route('admin.reports.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Reports</span>
                </a>

                
                <p class="sidebar-heading">ACCOUNT</p>

                
                <a href="<?php echo e(route('admin.profile.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('admin.profile.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            <?php else: ?>

                
                <p class="sidebar-heading">MAIN MENU</p>

                
                <a href="<?php echo e(route('user.dashboard')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('user.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                
                <a href="<?php echo e(route('user.dashboard')); ?>#parking-lots"
                   class="sidebar-link">
                    <i class="bi bi-p-square"></i>
                    <span>Parking Availability</span>
                </a>

                
                <a href="<?php echo e(route('user.dashboard')); ?>#active-session"
                   class="sidebar-link">
                    <i class="bi bi-car-front-fill"></i>
                    <span>My Parking Session</span>
                </a>

                
                <a href="<?php echo e(route('user.dashboard')); ?>#parking-history"
                   class="sidebar-link">
                    <i class="bi bi-clock-history"></i>
                    <span>Parking History</span>
                </a>

                
                <a href="<?php echo e(route('user.payments.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('user.payments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>My Payments</span>
                </a>

                
                <p class="sidebar-heading">ACCOUNT</p>

                
                <a href="<?php echo e(route('user.profile.index')); ?>"
                   class="sidebar-link <?php echo e(request()->routeIs('user.profile.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            <?php endif; ?>

        </div>

        
        <div class="sidebar-bottom">

            
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <button type="submit" class="sidebar-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </form>

            
            <div class="sidebar-footer">
                <i class="bi bi-shield-check me-1"></i>
                Smart Campus Parking System
            </div>

        </div>

    </aside>

    
    <main class="main-content">

        
        <header class="topbar">

            <div>
                <h6 class="mb-1 fw-bold">
                    Welcome, <?php echo e(auth()->user()->name); ?>!
                </h6>

                <small class="text-muted">
                    Smart Campus Parking Management System
                </small>
            </div>

            <div class="topbar-user">

                
                <div class="user-avatar">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>

                
                <div>
                    <p class="mb-0 fw-semibold small">
                        <?php echo e(auth()->user()->name); ?>

                    </p>

                    <span class="user-role">
                        <?php echo e(auth()->user()->role); ?>

                    </span>
                </div>

            </div>

        </header>

        
        <section class="page-content">

            
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    <?php echo e(session('success')); ?>


                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>
            <?php endif; ?>

            
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"
                     role="alert">

                    <?php echo e(session('error')); ?>


                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>
            <?php endif; ?>

            
            <?php if($errors->any()): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Please check the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

        </section>

    </main>

</div>


<?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/layouts/app.blade.php ENDPATH**/ ?>