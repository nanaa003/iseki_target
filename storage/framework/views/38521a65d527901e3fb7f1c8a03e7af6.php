<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Leader | Iseki Target'); ?></title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/adminlte.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/animations.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom-theme.css')); ?>">

    <?php echo $__env->yieldContent('style'); ?>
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
                            <span class="d-none d-md-inline ms-1"><?php echo e(session('login_name')); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-pink">
                                <i class="bi bi-person-circle fs-1"></i>
                                <p class="mt-2"><?php echo e(session('login_name')); ?></p>
                            </li>
                            <li class="user-footer">
                                <a href="<?php echo e(route('logout')); ?>" class="btn btn-outline-danger btn-sm float-end" data-no-swup>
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
                <a href="<?php echo e(route('leaders.dashboard.index')); ?>" class="brand-link" data-no-swup>
                    <span class="brand-text fw-light">Iseki Target</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column">
                        <li class="nav-item">
                            <a href="<?php echo e(route('leaders.dashboard.index')); ?>" class="nav-link <?php echo e(request()->routeIs('leaders.dashboard.*') ? 'active' : ''); ?>" data-no-swup>
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">INPUT DATA</li>

                        <li class="nav-item">
                            <a href="<?php echo e(route('leaders.score-target.index') ?? '#'); ?>" class="nav-link <?php echo e(request()->routeIs('leaders.score-target.*') ? 'active' : ''); ?>" data-no-swup>
                                <i class="nav-icon bi bi-bullseye"></i>
                                <p>Score Target</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('leaders.score-improvements.index') ?? '#'); ?>" class="nav-link <?php echo e(request()->routeIs('leaders.score-improvements.*') ? 'active' : ''); ?>" data-no-swup>
                                <i class="nav-icon bi bi-graph-up-arrow"></i>
                                <p>Score Improvement</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('leaders.temuans.index') ?? '#'); ?>" class="nav-link <?php echo e(request()->routeIs('leaders.temuans.*') ? 'active' : ''); ?>" data-no-swup>
                                <i class="nav-icon bi bi-search-heart"></i>
                                <p>Temuan</p>
                            </a>
                        </li>

                        <li class="nav-header">LAINNYA</li>

                        <li class="nav-item">
                            <a href="<?php echo e(route('logout')); ?>" class="nav-link" data-no-swup>
                                <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main id="swup-content" class="app-main <?php echo $__env->yieldContent('entrance', 'entrance-bounce'); ?>">
            <script src="<?php echo e(asset('assets/js/jquery.min.js')); ?>"></script>
            <script src="<?php echo e(asset('assets/js/bootstrap.bundle.min.js')); ?>"></script>
            <script src="<?php echo e(asset('assets/js/adminlte.min.js')); ?>"></script>
            <?php echo app('Illuminate\Foundation\Vite')(['resources/js/swup-init.js']); ?>

            <script>
                function openModal(id) {
                    var el = document.getElementById(id);
                    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
                }
            </script>

            <?php echo $__env->yieldContent('content'); ?>
            <?php echo $__env->yieldContent('script'); ?>
        </main>

        <footer class="app-footer">
            <div class="float-start d-none d-sm-inline">
                <strong>Iseki Target</strong>
            </div>
            <div class="float-end">
                <span>Copyright &copy; Iseki <?php echo e(date('Y')); ?></span>
            </div>
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/leaders/layouts/index.blade.php ENDPATH**/ ?>