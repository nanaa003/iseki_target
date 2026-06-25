<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Team | Iseki Target</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
    <style>
        body {
            background: var(--theme-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 15px 35px rgba(238, 94, 145, 0.2);
            animation: bounceIn 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        @keyframes bounceIn {
            from { opacity: 0; transform: translateY(30px) scale(0.9); }
            50%  { opacity: 1; transform: translateY(-10px) scale(1.02); }
            70%  { transform: translateY(5px) scale(0.98); }
            to   { transform: translateY(0) scale(1); }
        }
        .login-header {
            text-align: center;
            padding: 2.5rem 1.5rem 1rem;
        }
        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--theme-primary);
        }
        .login-body {
            padding: 1.5rem 2rem 2.5rem;
        }
        .input-group-text {
            background: transparent;
            border-right: none;
            color: var(--theme-primary);
        }
        .form-control {
            border-left: none;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #e0e0e0;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(238, 94, 145, 0.15);
            border-radius: 8px;
        }
        .btn-login {
            border-radius: 2rem;
            padding: 0.75rem 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-card card entrance-blurIn">
        <div class="login-header">
            <h1><i class="bi bi-people-fill"></i> Iseki Target</h1>
            <p class="text-muted">Login Team</p>
        </div>
        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <small>{{ $error }}</small><br>
                    @endforeach
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success py-2">
                    <small>{{ session('success') }}</small>
                </div>
            @endif
            <form method="POST" action="{{ route('teams.login.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="Name_Team" class="form-label">Nama Team</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                        <input type="text" class="form-control" id="Name_Team" name="Name_Team" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="Password_Team" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="Password_Team" name="Password_Team" required>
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
