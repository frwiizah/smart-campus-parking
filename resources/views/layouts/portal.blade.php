
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Smart Campus Parking')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #F4F6FA;
            color: #263445;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .portal-wrapper {
            min-height: 100vh;
        }

        .portal-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            min-width: 255px;
            height: 100vh;
            height: 100dvh;
            background: #142B4A;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 25px 17px;
            overflow-y: auto;
            z-index: 1000;
        }

        .portal-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 12px 30px;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: .2px;
        }

        .portal-brand i {
            font-size: 30px;
            color: #8DB9F0;
        }

        .portal-sidebar-heading {
            color: #91A5BD;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 22px 12px 10px;
        }

        .portal-sidebar-link {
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

        .portal-sidebar-link i {
            font-size: 17px;
        }

        .portal-sidebar-link.active,
        .portal-sidebar-link:hover {
            background: #294F78;
            color: #fff;
            font-weight: 600;
        }

        .portal-sidebar-bottom {
            margin-top: auto;
        }

        .portal-logout {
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

        .portal-logout:hover {
            background: rgba(255,255,255,.1);
        }

        .portal-sidebar-footer {
            color: #91A5BD;
            font-size: 10px;
            margin-top: 22px;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .portal-main {
            margin-left: 255px;
            min-width: 0;
        }

        .portal-topbar {
            min-height: 82px;
            background: #fff;
            border-bottom: 1px solid #E8ECF2;
            padding: 15px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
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
            font-size: 10px;
            color: #8995A5;
            text-transform: capitalize;
        }

        .portal-mobile-menu {
            display: none;
            border: 0;
            background: #E5EDF7;
            color: #244B76;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .portal-page-content {
            padding: 30px 32px;
        }

        .portal-alert {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {

            .portal-wrapper {
                display: block;
            }

            .portal-sidebar {
                position: relative;
                top: auto;
                left: auto;
                bottom: auto;
                width: 100%;
                min-width: 0;
                height: auto;
                min-height: 0;
                padding: 15px;
                overflow: visible;
            }

            .portal-brand {
                padding-bottom: 15px;
            }

            .portal-mobile-menu {
                display: inline-flex;
                margin-left: 12px;
            }

            .portal-sidebar-menu {
                display: none;
                padding-top: 10px;
            }

            .portal-sidebar-menu.show {
                display: block;
            }

            .portal-sidebar-bottom {
                margin-top: 10px;
            }

            .portal-sidebar-footer {
                display: none;
            }

            .portal-main {
                margin-left: 0;
            }

            .portal-topbar {
                padding: 15px;
            }

            .portal-page-content {
                padding: 20px 15px;
            }
        }

        @media (max-width: 480px) {
            .portal-topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="portal-wrapper">

    {{-- SIDEBAR --}}
    <aside class="portal-sidebar">

        {{-- BRAND --}}
        <div class="d-flex align-items-center justify-content-between">

            <div class="portal-brand">
                <i class="bi bi-car-front-fill"></i>

                <span>
                    Smart Campus<br>
                    Parking
                </span>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button type="button"
                    class="portal-mobile-menu"
                    id="portalMenuToggle"
                    aria-label="Toggle navigation"
                    aria-expanded="false">

                <i class="bi bi-list"></i>

            </button>

        </div>

        {{-- SIDEBAR MENU --}}
        <div class="portal-sidebar-menu" id="portalSidebarMenu">

            <p class="portal-sidebar-heading">MAIN MENU</p>

            {{-- DASHBOARD --}}
            <a href="{{ $dashboardRoute }}"
               class="portal-sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>

            </a>

            {{-- PARKING AVAILABILITY --}}
            <a href="{{ $dashboardRoute }}#parking-lots"
               class="portal-sidebar-link">

                <i class="bi bi-p-square"></i>
                <span>Parking Availability</span>

            </a>

            {{-- ACTIVE SESSION --}}
            <a href="{{ $dashboardRoute }}#active-session"
               class="portal-sidebar-link">

                <i class="bi bi-car-front-fill"></i>
                <span>My Parking Session</span>

            </a>

            {{-- PARKING HISTORY --}}
            <a href="{{ $dashboardRoute }}#parking-history"
               class="portal-sidebar-link">

                <i class="bi bi-clock-history"></i>
                <span>Parking History</span>

            </a>

            {{-- MY PAYMENTS --}}
            <a href="{{ route('user.payments.index') }}"
               class="portal-sidebar-link {{ request()->routeIs('user.payments.*') ? 'active' : '' }}">

                <i class="bi bi-credit-card"></i>
                <span>My Payments</span>

            </a>

            {{-- MY PROFILE --}}
            <a href="{{ route('user.profile.index') }}"
               class="portal-sidebar-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">

                <i class="bi bi-person-circle"></i>
                <span>My Profile</span>

            </a>

        </div>

        {{-- SIDEBAR BOTTOM --}}
        <div class="portal-sidebar-bottom">

            <form action="{{ $logoutRoute }}" method="POST">
                @csrf

                <button type="submit" class="portal-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </form>

            <div class="portal-sidebar-footer">
                <i class="bi bi-shield-check me-1"></i>
                Smart Campus Parking System
            </div>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="portal-main">

        {{-- TOPBAR --}}
        <header class="portal-topbar">

            <div>
                <h6 class="mb-1 fw-bold">
                    Welcome, {{ $displayName }}!
                </h6>

                <small class="text-muted">
                    Smart Campus Parking Management System
                </small>
            </div>

            {{-- USER INFORMATION --}}
            <div class="portal-user">

                <div class="portal-avatar">
                    {{ strtoupper(substr($displayName, 0, 1)) }}
                </div>

                <div>
                    <p class="mb-0 fw-semibold small">
                        {{ $displayName }}
                    </p>

                    <span class="portal-user-role">
                        {{ ucfirst($role) }} Access
                    </span>
                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="portal-page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show portal-alert"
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
                <div class="alert alert-danger alert-dismissible fade show portal-alert"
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
                <div class="alert alert-danger portal-alert" role="alert">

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

{{-- MOBILE SIDEBAR SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuButton = document.getElementById('portalMenuToggle');
    const sidebarMenu = document.getElementById('portalSidebarMenu');

    if (menuButton && sidebarMenu) {

        menuButton.addEventListener('click', function () {

            sidebarMenu.classList.toggle('show');

            const isExpanded = sidebarMenu.classList.contains('show');

            menuButton.setAttribute('aria-expanded', isExpanded);

            menuButton.innerHTML = isExpanded
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';

        });

    }

});
</script>

@stack('scripts')

</body>
</html>
