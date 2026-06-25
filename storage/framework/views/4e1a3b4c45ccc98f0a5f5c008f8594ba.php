<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Iseki Target</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>">
        
    <!-- Dynamic Favicon -->
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("target", "KPI"); });</script>

    <!-- Dynamic Favicon Assets -->
    <link rel="stylesheet" href="/iseki_pro_app/css/icon.css">
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("target", "KPI"); });</script>

    <style>
        body {
            background: linear-gradient(135deg, #fcb6c9 0%, #ee5e91 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .login-header {
            text-align: center;
            padding: 2rem 1rem 1rem;
        }
        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 300;
            color: #333;
        }
        .login-body {
            padding: 2rem;
        }
        .btn-login {
            border-radius: 2rem;
            padding: 0.5rem 1rem;
        }
        .btn-pink {
            background: #ee5e91;
            border-color: #ee5e91;
            color: #fff;
        }
        .btn-pink:hover {
            background: #d94d7d;
            border-color: #d94d7d;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card card">
        <div class="login-header">
            <h1><i class="bi bi-target"></i> Iseki Target</h1>
            <p class="text-muted">Silakan login</p>
        </div>
        <div class="login-body">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <small><?php echo e($error); ?></small><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <?php if(session('success')): ?>
                <div class="alert alert-success py-2">
                    <small><?php echo e(session('success')); ?></small>
                </div>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('login.post')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="Username_User" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" class="form-control" id="Username_User" name="Username_User" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="Password_User" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="Password_User" name="Password_User" required>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-pink btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/auths/login.blade.php ENDPATH**/ ?>