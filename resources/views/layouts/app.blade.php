
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#142B4A">

    <title>@yield('title', 'Smart Campus Parking')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        .app-wrapper {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
        }

        .main-content {
            width: calc(100% - 255px);
            min-width: 0;
            margin-left: 255px;
            transition: margin-left .25s ease, width .25s ease;
        }

        /* FIXED SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;

            width: 255px;
            min-width: 255px;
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
                        min-width .25s ease;
        }

        .sidebar-brand {
            min-height: 65px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 12px 20px;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: .2px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .sidebar-brand i {
            font-size: 30px;
            color: #8DB9F0;
            flex-shrink: 0;
        }

        /* SCROLLABLE MENU */
        .sidebar-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none;
        }

        .sidebar-heading {
            color: #91A5BD;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 20px 12px 9px;
            white-space: nowrap;
        }

        .sidebar-link {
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

        .sidebar-link i {
            width: 22px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-link.active {
            background: #294F78;
            color: #fff;
            font-weight: 600;
        }

        .sidebar-link:hover:not(.disabled) {
            background: #294F78;
            color: #fff;
        }

        .sidebar-link.disabled {
            opacity: .55;
            cursor: default;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            color: #AFC4DD;
        }

        /* SIDEBAR BOTTOM */
        .sidebar-bottom {
            flex-shrink: 0;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .sidebar-logout {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            border: 1px solid rgba(255,255,255,.15);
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

        .sidebar-logout:hover {
            background: rgba(255,255,255,.1);
        }

        .sidebar-logout i {
            width: 22px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-footer {
            color: #91A5BD;
            font-size: 10px;
            margin-top: 12px;
            padding: 12px 5px 0;
            text-align: center;
        }

        /* DESKTOP COLLAPSED */
        @media (min-width: 769px) {

            .app-wrapper.sidebar-collapsed .sidebar {
                width: 82px;
                min-width: 82px;
            }

            .app-wrapper.sidebar-collapsed .main-content {
                width: calc(100% - 82px);
                margin-left: 82px;
            }

            .app-wrapper.sidebar-collapsed .sidebar-brand {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .app-wrapper.sidebar-collapsed .sidebar-brand span,
            .app-wrapper.sidebar-collapsed .sidebar-heading,
            .app-wrapper.sidebar-collapsed .sidebar-link span,
            .app-wrapper.sidebar-collapsed .sidebar-logout span,
            .app-wrapper.sidebar-collapsed .sidebar-footer,
            .app-wrapper.sidebar-collapsed .coming-soon {
                display: none;
            }

            .app-wrapper.sidebar-collapsed .sidebar-link,
            .app-wrapper.sidebar-collapsed .sidebar-logout {
                justify-content: center;
                padding-left: 8px;
                padding-right: 8px;
            }

            .app-wrapper.sidebar-collapsed .sidebar-link i,
            .app-wrapper.sidebar-collapsed .sidebar-logout i {
                width: auto;
                font-size: 20px;
            }
        }

        /* TOPBAR */
        .topbar {
            width: 100%;
            min-height: 82px;
            background: #fff;
            border-bottom: 1px solid #E8ECF2;
            padding: 15px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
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
            flex-shrink: 0;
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

        /* SIDEBAR TOGGLE */
        .sidebar-toggle {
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

        .sidebar-toggle:hover {
            background: #EAF1F9;
        }

        .sidebar-close {
            display: none;
        }

        .sidebar-backdrop {
            display: none;
        }

        /* PAGE CONTENT */
        .page-content {
            width: 100%;
            min-width: 0;
            padding: 30px 32px;
        }

        /* MOBILE */
        @media (max-width: 768px) {

            .app-wrapper {
                display: block;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;

                width: 280px;
                min-width: 0;
                max-width: 85vw;

                height: 100vh;
                height: 100dvh;

                padding: 22px 16px 16px;

                transform: translateX(-105%);
                box-shadow: 8px 0 28px rgba(0,0,0,.18);

                transition: transform .25s ease;
            }

            .app-wrapper.drawer-open .sidebar {
                transform: translateX(0);
            }

            .app-wrapper.sidebar-collapsed .sidebar {
                width: 280px;
                min-width: 0;
                padding: 22px 16px 16px;
            }

            .app-wrapper.sidebar-collapsed .sidebar-brand {
                justify-content: flex-start;
                padding-left: 12px;
                padding-right: 12px;
            }

            .app-wrapper.sidebar-collapsed .sidebar-brand span,
            .app-wrapper.sidebar-collapsed .sidebar-heading,
            .app-wrapper.sidebar-collapsed .sidebar-link span,
            .app-wrapper.sidebar-collapsed .sidebar-logout span,
            .app-wrapper.sidebar-collapsed .sidebar-footer {
                display: block;
            }

            .app-wrapper.sidebar-collapsed .sidebar-link,
            .app-wrapper.sidebar-collapsed .sidebar-logout {
                justify-content: flex-start;
                padding: 11px 13px;
            }

            .app-wrapper.sidebar-collapsed .sidebar-link i,
            .app-wrapper.sidebar-collapsed .sidebar-logout i {
                width: 22px;
                font-size: 18px;
            }

            .main-content,
            .app-wrapper.sidebar-collapsed .main-content {
                width: 100%;
                margin-left: 0;
            }

            .topbar {
                min-height: 72px;
                padding: 14px 15px;
            }

            .topbar-left {
                gap: 10px;
            }

            .topbar h6 {
                font-size: 13px;
            }

            .topbar small {
                font-size: 10px;
            }

            .topbar-user > div:last-child {
                display: none;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
            }

            .page-content {
                padding: 20px 15px;
            }

            .sidebar-close {
                position: absolute;
                top: 25px;
                right: 15px;
                width: 34px;
                height: 34px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 8px;
                background: rgba(255,255,255,.12);
                color: #fff;
                font-size: 17px;
                cursor: pointer;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                display: block;
                background: rgba(10,20,35,.5);
                opacity: 0;
                visibility: hidden;
                z-index: 1050;
                transition: opacity .25s ease, visibility .25s ease;
            }

            .app-wrapper.drawer-open .sidebar-backdrop {
                opacity: 1;
                visibility: visible;
            }

            body.drawer-active {
                overflow: hidden;
            }
        }

        @media (max-width: 380px) {

            .topbar {
                padding-left: 10px;
                padding-right: 10px;
            }

            .topbar h6 {
                font-size: 12px;
            }

            .sidebar-toggle {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app-wrapper" id="appWrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="appSidebar">

        <div class="sidebar-brand">
            <i class="bi bi-car-front-fill"></i>

            <span>
                Smart Campus<br>
                Parking
            </span>
        </div>

        <button type="button"
                class="sidebar-close"
                id="sidebarClose"
                aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>

        {{-- SCROLLABLE MENU --}}
        <div class="sidebar-menu">

            @if(auth()->user()->role === 'admin')

                <p class="sidebar-heading">MAIN MENU</p>

                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('parking-lots.index') }}"
                   title="Parking Spaces"
                   class="sidebar-link {{ request()->routeIs('parking-lots.*') ? 'active' : '' }}">
                    <i class="bi bi-p-square"></i>
                    <span>Parking Spaces</span>
                </a>

                <a href="{{ route('admin.parking-sessions.index') }}"
                   title="Parking Sessions"
                   class="sidebar-link {{ request()->routeIs('admin.parking-sessions.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front-fill"></i>
                    <span>Parking Sessions</span>
                </a>

                <a href="{{ route('admin.extensions.index') }}"
                   title="Extension Requests"
                   class="sidebar-link {{ request()->routeIs('admin.extensions.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Extension Requests</span>
                </a>

                <a href="{{ route('admin.cctv.index') }}"
                   title="CCTV Monitoring"
                   class="sidebar-link {{ request()->routeIs('admin.cctv.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-video"></i>
                    <span>CCTV Monitoring</span>
                </a>

                <a href="{{ route('admin.compounds.index') }}"
                   title="Compounds"
                   class="sidebar-link {{ request()->routeIs('admin.compounds.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Compounds</span>
                </a>

                <a href="{{ route('admin.payments.index') }}"
                   title="Payments"
                   class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>

                <p class="sidebar-heading">MANAGEMENT</p>

                <a href="{{ route('admin.users.index') }}"
                   title="User Management"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>User Management</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   title="Reports"
                   class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Reports</span>
                </a>

                <p class="sidebar-heading">ACCOUNT</p>

                <a href="{{ route('admin.profile.index') }}"
                   title="My Profile"
                   class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            @else

                <p class="sidebar-heading">MAIN MENU</p>

                <a href="{{ route('user.dashboard') }}"
                   title="Dashboard"
                   class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('user.dashboard') }}#parking-lots"
                   title="Parking Availability"
                   class="sidebar-link">
                    <i class="bi bi-p-square"></i>
                    <span>Parking Availability</span>
                </a>

                <a href="{{ route('user.dashboard') }}#active-session"
                   title="My Parking Session"
                   class="sidebar-link">
                    <i class="bi bi-car-front-fill"></i>
                    <span>My Parking Session</span>
                </a>

                <a href="{{ route('user.dashboard') }}#parking-history"
                   title="Parking History"
                   class="sidebar-link">
                    <i class="bi bi-clock-history"></i>
                    <span>Parking History</span>
                </a>

                <a href="{{ route('user.payments.index') }}"
                   title="My Payments"
                   class="sidebar-link {{ request()->routeIs('user.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>My Payments</span>
                </a>

                <p class="sidebar-heading">ACCOUNT</p>

                <a href="{{ route('user.profile.index') }}"
                   title="My Profile"
                   class="sidebar-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>

            @endif

        </div>

        {{-- SIDEBAR BOTTOM --}}
        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="sidebar-logout"
                        title="Logout">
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

    {{-- MOBILE BACKDROP --}}
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Toggle sidebar"
                        aria-expanded="true">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>

                <div>
                    <h6 class="mb-1 fw-bold">
                        Welcome, {{ auth()->user()->name }}!
                    </h6>

                    <small class="text-muted">
                        Smart Campus Parking Management System
                    </small>
                </div>

            </div>

            <div class="topbar-user">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <p class="mb-0 fw-semibold small">
                        {{ auth()->user()->name }}
                    </p>

                    <span class="user-role">
                        {{ auth()->user()->role }}
                    </span>
                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show"
                     role="alert">

                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">

                    <strong>Please check the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const wrapper = document.getElementById('appWrapper');
    const toggle = document.getElementById('sidebarToggle');
    const close = document.getElementById('sidebarClose');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!wrapper || !toggle || !close || !backdrop) {
        return;
    }

    const mobile = window.matchMedia('(max-width: 768px)');

    function updateToggle() {

        const isOpen = mobile.matches
            ? wrapper.classList.contains('drawer-open')
            : !wrapper.classList.contains('sidebar-collapsed');

        toggle.setAttribute('aria-expanded', String(isOpen));

        if (mobile.matches) {
            toggle.innerHTML = '<i class="bi bi-list"></i>';
        } else {
            toggle.innerHTML = isOpen
                ? '<i class="bi bi-layout-sidebar-inset"></i>'
                : '<i class="bi bi-layout-sidebar"></i>';
        }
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

    close.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);

    wrapper.querySelectorAll('.sidebar-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobile.matches) {
                closeDrawer();
            }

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


@stack('scripts')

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
