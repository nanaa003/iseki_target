<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin | Iseki Target')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/transitions.css') }}">
    
    <!-- Dynamic Favicon -->
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("target", "KPI"); });</script>

    <!-- Dynamic Favicon Assets -->
    <link rel="stylesheet" href="/iseki_pro_app/css/icon.css">
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("target", "KPI"); });</script>

    @yield('style')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="d-none d-md-inline ms-1">{{ session('login_name') }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-pink">
                                <i class="bi bi-person-circle fs-1"></i>
                                <p class="mt-2">{{ session('login_name') }}</p>
                            </li>
                            <li class="user-footer">
                                <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm float-end" data-no-swup>
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('admins.dashboard.index') }}" class="brand-link">
                    <span class="brand-text fw-light">Iseki Target</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admins.dashboard.index') }}" class="nav-link {{ request()->routeIs('admins.dashboard.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">DATA MASTER</li>

                        <li class="nav-item">
                            <a href="{{ route('admins.divisions.index') ?? '#' }}" class="nav-link {{ request()->routeIs('admins.divisions.*') ? 'active' : '' }}" data-no-swup>
                                <i class="nav-icon bi bi-building"></i>
                                <p>Divisi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admins.teams.index') ?? '#' }}" class="nav-link {{ request()->routeIs('admins.teams.*') ? 'active' : '' }}" data-no-swup>
                                <i class="nav-icon bi bi-people"></i>
                                <p>Team</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admins.categories.index') ?? '#' }}" class="nav-link {{ request()->routeIs('admins.categories.*') ? 'active' : '' }}" data-no-swup>
                                <i class="nav-icon bi bi-tags"></i>
                                <p>Kategori</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admins.users.index') }}" class="nav-link {{ request()->routeIs('admins.users.*') ? 'active' : '' }}" data-no-swup>
                                <i class="nav-icon bi bi-person-gear"></i>
                                <p>Data User</p>
                            </a>
                        </li>

                        <li class="nav-header">LAINNYA</li>

                        <li class="nav-item">
                            <a href="{{ route('logout') }}" class="nav-link" data-no-swup>
                                <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main id="swup-content" class="app-main @yield('entrance', 'entrance-bounce')">
            <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
            <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('assets/js/adminlte.min.js') }}"></script>
            @vite(['resources/js/swup-init.js'])

            <script>
                function openModal(id) {
                    var el = document.getElementById(id);
                    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
                }
            </script>

            @yield('content')
            @yield('script')
        </main>

        <footer class="app-footer">
            <div class="float-start d-none d-sm-inline">
                <strong>Iseki Target</strong>
            </div>
            <div class="float-end">
                <span>Copyright &copy; Iseki {{ date('Y') }}</span>
            </div>
        </footer>
    </div>
</body>
</html>
