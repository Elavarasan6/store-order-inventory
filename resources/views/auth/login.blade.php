<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | RetailPro</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { min-height: 100vh; font-family: "DM Sans", sans-serif; background: #f4f7fb; }
        .login-panel { min-height: 100vh; }
        .brand-panel { background: linear-gradient(145deg, #111827, #312e81); color: white; }
        .brand-mark { width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg,#6366f1,#8b5cf6); display:grid; place-items:center; }
        .login-card { width:100%; max-width:430px; }
        .form-control { min-height:48px; border-radius:10px; }
        .btn-primary { min-height:48px; border-radius:10px; background:#4f46e5; border-color:#4f46e5; font-weight:700; }
    </style>
</head>
<body>
<div class="row g-0 login-panel">
    <div class="col-lg-7 d-none d-lg-flex brand-panel align-items-center p-5">
        <div>
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="brand-mark"><i class="bi bi-bag-check-fill fs-4"></i></span>
                <div><div class="fs-3 fw-bold">RetailPro</div><div class="text-white-50">Store Management System</div></div>
            </div>
            <h1 class="display-5 fw-bold mb-3">Manage every sale,<br>product and customer.</h1>
            <p class="text-white-50 fs-5">Secure billing and real-time inventory for every store counter.</p>
        </div>
    </div>
    <div class="col-lg-5 d-flex align-items-center justify-content-center p-4">
        <div class="login-card">
            <div class="d-lg-none d-flex align-items-center gap-2 mb-4">
                <span class="brand-mark" style="width:42px;height:42px"><i class="bi bi-bag-check-fill"></i></span>
                <strong>RetailPro</strong>
            </div>
            <h1 class="h3 fw-bold mb-2">Welcome back</h1>
            <p class="text-secondary mb-4">Sign in to access your store workspace.</p>
            @if ($errors->any())
                <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@retailpro.local" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                    <label for="remember" class="form-check-label text-secondary">Keep me signed in</label>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="loginSubmit">
                    <span class="login-label"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</span>
                    <span class="login-loading d-none"><span class="spinner-border spinner-border-sm me-2"></span>Signing in...</span>
                </button>
            </form>
        </div>
    </div>
</div>
<script>
const loginForm = document.querySelector('form[action="{{ route('login.store') }}"]');
loginForm?.addEventListener('submit', () => {
    const button = document.getElementById('loginSubmit');
    button.disabled = true;
    button.querySelector('.login-label').classList.add('d-none');
    button.querySelector('.login-loading').classList.remove('d-none');
});
</script>
</body>
</html>
