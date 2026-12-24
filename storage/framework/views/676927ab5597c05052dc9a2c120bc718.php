
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="manifest" href="<?php echo e(asset('manifest.webmanifest')); ?>">
    <meta name="theme-color" content="#142B4A">

    <title><?php echo $__env->yieldContent('title', 'Smart Campus Parking'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* MAIN LAYOUT */
        .portal-wrapper {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .portal-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            height: 100vh;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            padding: 22px 16px 16px;
            background: #142B4A;
            color: #fff;
            overflow: hidden;
            z-index: 1100;
            transition: width .25s ease,
                        transform .25s ease;
        }

        .portal-brand {
            min-height: 65px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 12px 20px;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .portal-brand i {
            font-size: 30px;
            color: #8DB9F0;
            flex-shrink: 0;
        }

        /* SCROLLABLE MENU */
        .portal-sidebar-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        .portal-sidebar-menu::-webkit-scrollbar {
            display: none;
        }

        .portal-sidebar-heading {
            margin: 20px 12px 9px;
            color: #91A5BD;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            white-space: nowrap;
        }

        .portal-sidebar-link {
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 9px;
            color: #C4D0DF;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease;
        }

        .portal-sidebar-link i {
            width: 22px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        .portal-sidebar-link:hover {
            background: rgba(255,255,255,.09);
            color: #fff;
        }

        .portal-sidebar-link.active {
            background: #294F78;
            color: #fff;
            font-weight: 600;
        }

        /* FIXED BOTTOM */
        .portal-sidebar-bottom {
            flex-shrink: 0;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .portal-logout {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 9px;
            background: transparent;
            color: #F5B9B9;
            font-size: 13px;
            font-weight: 500;
            text-align: left;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s ease;
        }

        .portal-logout:hover {
            background: rgba(255,255,255,.09);
        }

        .portal-logout i {
            width: 22px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        .portal-sidebar-footer {
            padding: 12px 5px 0;
            color: #91A5BD;
            font-size: 10px;
            text-align: center;
        }

        /* COLLAPSED DESKTOP */
        .portal-wrapper.sidebar-collapsed .portal-sidebar {
            width: 82px;
            padding-left: 12px;
            padding-right: 12px;
        }

        .portal-wrapper.sidebar-collapsed .portal-main {
            margin-left: 82px;
        }

        .portal-wrapper.sidebar-collapsed .portal-brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .portal-wrapper.sidebar-collapsed .portal-brand span,
        .portal-wrapper.sidebar-collapsed .portal-sidebar-heading,
        .portal-wrapper.sidebar-collapsed .portal-sidebar-link span,
        .portal-wrapper.sidebar-collapsed .portal-logout span,
        .portal-wrapper.sidebar-collapsed .portal-sidebar-footer {
            display: none;
        }

        .portal-wrapper.sidebar-collapsed .portal-sidebar-link,
        .portal-wrapper.sidebar-collapsed .portal-logout {
            justify-content: center;
            padding-left: 8px;
            padding-right: 8px;
        }

        .portal-wrapper.sidebar-collapsed .portal-sidebar-link i,
        .portal-wrapper.sidebar-collapsed .portal-logout i {
            width: auto;
            font-size: 20px;
        }

        /* MAIN CONTENT */
        .portal-main {
            min-width: 0;
            margin-left: 255px;
            transition: margin-left .25s ease;
        }

        /* TOPBAR */
        .portal-topbar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 32px;
            background: #fff;
            border-bottom: 1px solid #E8ECF2;
        }

        .portal-topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .portal-topbar h6 {
            color: #263445;
            font-size: 15px;
        }

        .portal-topbar small {
            font-size: 11px;
        }

        .portal-user {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .portal-avatar {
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

        .portal-user-role {
            color: #8995A5;
            font-size: 10px;
            text-transform: capitalize;
        }

        /* TOGGLE BUTTON */
        .portal-toggle {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            background: #fff;
            color: #244B76;
            font-size: 20px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .portal-toggle:hover {
            background: #EAF1F9;
        }

        /* PAGE CONTENT */
        .portal-page-content {
            padding: 30px 32px;
        }

        .portal-alert {
            margin-bottom: 20px;
        }

        /* MOBILE BACKDROP */
        .portal-sidebar-backdrop {
            display: none;
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .portal-sidebar {
                width: 280px;
                max-width: 85vw;
                transform: translateX(-105%);
                box-shadow: 8px 0 28px rgba(0,0,0,.18);
            }

            .portal-wrapper.drawer-open .portal-sidebar {
                transform: translateX(0);
            }

            .portal-wrapper.sidebar-collapsed .portal-sidebar {
                width: 280px;
                padding: 22px 16px 16px;
            }

            .portal-wrapper.sidebar-collapsed .portal-brand {
                justify-content: flex-start;
                padding-left: 12px;
                padding-right: 12px;
            }

            .portal-wrapper.sidebar-collapsed .portal-brand span,
            .portal-wrapper.sidebar-collapsed .portal-sidebar-heading,
            .portal-wrapper.sidebar-collapsed .portal-sidebar-link span,
            .portal-wrapper.sidebar-collapsed .portal-logout span,
            .portal-wrapper.sidebar-collapsed .portal-sidebar-footer {
                display: block;
            }

            .portal-wrapper.sidebar-collapsed .portal-sidebar-link,
            .portal-wrapper.sidebar-collapsed .portal-logout {
                justify-content: flex-start;
                padding: 11px 13px;
            }

            .portal-wrapper.sidebar-collapsed .portal-sidebar-link i,
            .portal-wrapper.sidebar-collapsed .portal-logout i {
                width: 22px;
                font-size: 18px;
            }

            .portal-main {
                margin-left: 0;
            }

            .portal-wrapper.sidebar-collapsed .portal-main {
                margin-left: 0;
            }

            .portal-topbar {
                min-height: 72px;
                padding: 14px 15px;
            }

            .portal-topbar-left {
                gap: 10px;
            }

            .portal-topbar h6 {
                font-size: 13px;
            }

            .portal-topbar small {
                font-size: 10px;
            }

            .portal-user > div:last-child {
                display: none;
            }

            .portal-avatar {
                width: 35px;
                height: 35px;
            }

            .portal-page-content {
                padding: 20px 15px;
            }

            .portal-sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1050;
                background: rgba(10,20,35,.5);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }

            .portal-wrapper.drawer-open .portal-sidebar-backdrop {
                opacity: 1;
                visibility: visible;
            }

            body.drawer-active {
                overflow: hidden;
            }
        }

        @media (max-width: 380px) {
            .portal-topbar {
                padding-left: 10px;
                padding-right: 10px;
            }

            .portal-topbar h6 {
                font-size: 12px;
            }

            .portal-toggle {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

<div class="portal-wrapper" id="portalWrapper">

    
    <aside class="portal-sidebar" id="portalSidebar">

        <div class="portal-brand">
            <i class="bi bi-car-front-fill"></i>
            <span>Smart Campus<br>Parking</span>
        </div>

        
        <div class="portal-sidebar-menu" id="portalSidebarMenu">

            <p class="portal-sidebar-heading">MAIN MENU</p>

            <a href="<?php echo e($dashboardRoute); ?>"
               title="Dashboard"
               class="portal-sidebar-link <?php echo e(request()->routeIs('user.dashboard', 'guest.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?php echo e($dashboardRoute); ?>#parking-lots"
               title="Parking Availability"
               class="portal-sidebar-link">
                <i class="bi bi-p-square"></i>
                <span>Parking Availability</span>
            </a>

            <a href="<?php echo e($dashboardRoute); ?>#active-session"
               title="My Parking Session"
               class="portal-sidebar-link">
                <i class="bi bi-car-front-fill"></i>
                <span>My Parking Session</span>
            </a>

            <a href="<?php echo e($dashboardRoute); ?>#parking-history"
               title="Parking History"
               class="portal-sidebar-link">
                <i class="bi bi-clock-history"></i>
                <span>Parking History</span>
            </a>

            <?php if(!session()->has('guest_user.token')): ?>

                <a href="<?php echo e(route('user.payments.index')); ?>"
                   title="My Payments"
                   class="portal-sidebar-link <?php echo e(request()->routeIs('user.payments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>My Payments</span>
                </a>

            <?php endif; ?>

            <p class="portal-sidebar-heading">ACCOUNT</p>

            <?php if(session()->has('guest_user.token')): ?>

                <a href="<?php echo e(route('guest.profile.index')); ?>"
                   title="My Profile"
                   class="portal-sidebar-link <?php echo e(request()->routeIs('guest.profile.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            <?php else: ?>

                <a href="<?php echo e(route('user.profile.index')); ?>"
                   title="My Profile"
                   class="portal-sidebar-link <?php echo e(request()->routeIs('user.profile.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            <?php endif; ?>

        </div>

        
        <div class="portal-sidebar-bottom">

            <form action="<?php echo e($logoutRoute); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <button type="submit"
                        class="portal-logout"
                        title="Logout">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </form>

            <div class="portal-sidebar-footer">
                <i class="bi bi-shield-check me-1"></i>
                <span>Smart Campus Parking System</span>
            </div>

        </div>

    </aside>

    
    <button type="button"
            class="portal-sidebar-backdrop"
            id="portalSidebarBackdrop"
            aria-label="Close navigation menu">
    </button>

    
    <main class="portal-main">

        <header class="portal-topbar">

            <div class="portal-topbar-left">

                <button type="button"
                        class="portal-toggle"
                        id="portalMenuToggle"
                        aria-label="Toggle sidebar"
                        aria-controls="portalSidebar"
                        aria-expanded="true">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>

                <div>
                    <h6 class="mb-1 fw-bold">
                        Welcome, <?php echo e($displayName); ?>!
                    </h6>
                    <small class="text-muted">
                        Smart Campus Parking Management System
                    </small>
                </div>

            </div>

            <div class="portal-user">

                <div class="portal-avatar">
                    <?php echo e(strtoupper(substr($displayName, 0, 1))); ?>

                </div>

                <div>
                    <p class="mb-0 fw-semibold small">
                        <?php echo e($displayName); ?>

                    </p>
                    <span class="portal-user-role">
                        <?php echo e(ucfirst($role)); ?> Access
                    </span>
                </div>

            </div>

        </header>

        <section class="portal-page-content">

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show portal-alert"
                     role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show portal-alert"
                     role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger portal-alert" role="alert">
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const wrapper = document.getElementById('portalWrapper');
    const toggle = document.getElementById('portalMenuToggle');
    const backdrop = document.getElementById('portalSidebarBackdrop');
    const sidebar = document.getElementById('portalSidebar');

    if (!wrapper || !toggle || !backdrop || !sidebar) return;

    const mobile = window.matchMedia('(max-width: 768px)');

    function updateToggle() {
        const isOpen = mobile.matches
            ? wrapper.classList.contains('drawer-open')
            : !wrapper.classList.contains('sidebar-collapsed');

        toggle.setAttribute('aria-expanded', String(isOpen));

        toggle.innerHTML = mobile.matches
            ? '<i class="bi bi-list"></i>'
            : (isOpen
                ? '<i class="bi bi-layout-sidebar-inset"></i>'
                : '<i class="bi bi-layout-sidebar"></i>');
    }

    function closeDrawer() {
        wrapper.classList.remove('drawer-open');
        document.body.classList.remove('drawer-active');
        updateToggle();
    }

    toggle.addEventListener('click', function () {
        if (mobile.matches) {
            wrapper.classList.toggle('drawer-open');

            document.body.classList.toggle(
                'drawer-active',
                wrapper.classList.contains('drawer-open')
            );
        } else {
            wrapper.classList.toggle('sidebar-collapsed');
        }

        updateToggle();
    });

    backdrop.addEventListener('click', closeDrawer);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (mobile.matches) closeDrawer();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && mobile.matches) {
            closeDrawer();
        }
    });

    mobile.addEventListener('change', function () {
        wrapper.classList.remove('drawer-open');
        wrapper.classList.remove('sidebar-collapsed');
        document.body.classList.remove('drawer-active');
        updateToggle();
    });

    updateToggle();
});
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/service-worker.js')
                .then(function (registration) {
                    console.log(
                        'Smart Campus Parking PWA: Service Worker registered.',
                        registration.scope
                    );
                })
                .catch(function (error) {
                    console.error(
                        'Smart Campus Parking PWA registration failed:',
                        error
                    );
                });
        });
    }
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\smart-campus-parking\resources\views/layouts/portal.blade.php ENDPATH**/ ?>