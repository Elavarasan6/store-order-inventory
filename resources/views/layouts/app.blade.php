<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Store Billing')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar: #111827;
            --sidebar-soft: #1f2937;
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --surface: #ffffff;
            --canvas: #f4f7fb;
            --text: #182230;
            --muted: #667085;
            --border: #e7eaf0;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--canvas); color: var(--text); font-family: "DM Sans", system-ui, sans-serif; }
        .app-shell { min-height: 100vh; }
        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: 248px; z-index: 1040;
            background: var(--sidebar); color: #fff; padding: 22px 16px;
            display: flex; flex-direction: column;
        }
        .brand { display: flex; align-items: center; gap: 11px; color: #fff; text-decoration: none; padding: 4px 10px 24px; }
        .brand-mark { width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: linear-gradient(135deg, #6366f1, #8b5cf6); box-shadow: 0 8px 20px rgba(99,102,241,.35); }
        .brand-name { font-size: 17px; font-weight: 700; line-height: 1.1; }
        .brand-name span { display: block; color: #98a2b3; font-size: 11px; font-weight: 500; margin-top: 3px; }
        .nav-label { color: #98a2b3; font-size: 11px; font-weight: 700; letter-spacing: .09em; padding: 0 12px; margin: 8px 0 8px; text-transform: uppercase; }
        .side-nav { display: grid; gap: 5px; }
        .side-link { display: flex; align-items: center; gap: 12px; color: #cbd5e1; text-decoration: none; padding: 11px 12px; border-radius: 10px; font-size: 14px; font-weight: 600; transition: .18s ease; }
        .side-link i { width: 20px; font-size: 17px; text-align: center; }
        .side-link:hover { color: #fff; background: var(--sidebar-soft); }
        .side-link.active { color: #fff; background: linear-gradient(90deg, rgba(99,102,241,.95), rgba(79,70,229,.78)); box-shadow: 0 8px 22px rgba(79,70,229,.25); }
        .sidebar-footer { margin-top: auto; padding: 12px; border-top: 1px solid rgba(255,255,255,.08); color: #98a2b3; font-size: 12px; }
        .main-area { margin-left: 248px; min-height: 100vh; }
        .topbar { height: 76px; background: rgba(255,255,255,.92); border-bottom: 1px solid var(--border); backdrop-filter: blur(12px); display: flex; align-items: center; padding: 0 32px; position: sticky; top: 0; z-index: 1030; }
        .topbar-title { font-size: 14px; color: var(--muted); }
        .topbar-title strong { color: var(--text); display: block; font-size: 16px; }
        .topbar-actions { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .icon-button { width: 40px; height: 40px; border: 1px solid var(--border); border-radius: 10px; background: #fff; color: #667085; display: grid; place-items: center; text-decoration: none; }
        .place-items-center { place-items: center; }
        .avatar { width: 40px; height: 40px; border-radius: 12px; background: #eef2ff; color: var(--primary); display: grid; place-items: center; font-weight: 700; }
        .content { max-width: 1500px; margin: 0 auto; padding: 28px 32px 48px; }
        .card { border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 8px 30px rgba(16,24,40,.045); }
        .card-header { background: #fff; border-bottom: 1px solid var(--border); border-radius: 16px 16px 0 0 !important; }
        .table th { color: #667085; font-size: 12px; letter-spacing: .02em; white-space: nowrap; text-transform: uppercase; }
        .table td { vertical-align: middle; }
        .btn { border-radius: 9px; font-weight: 600; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .form-control, .form-select { border-color: #dfe3ea; border-radius: 9px; min-height: 42px; }
        .form-control:focus, .form-select:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,.12); }
        .mobile-menu { display: none; }
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 { font-size: 26px; font-weight: 700; letter-spacing: -.02em; }
        .page-heading p { color: var(--muted); margin-bottom: 0; }
        .surface-toolbar { display: flex; align-items: center; gap: 12px; padding: 18px 20px; border-bottom: 1px solid var(--border); }
        .search-box { position: relative; max-width: 420px; }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #98a2b3; }
        .search-box .form-control { padding-left: 38px; }
        .table-card { overflow: hidden; }
        .table-card table { margin-bottom: 0; }
        .table-card tbody tr { transition: background .15s ease; }
        .table-card tbody tr:hover { background: #fafbff; }
        .table-card tbody td { border-color: #eef0f4; padding: 15px 12px; }
        .table-card thead th { background: #fafbfc; border-bottom: 1px solid var(--border); padding: 12px; }
        .product-code { background: #f2f4f7; color: #475467; border-radius: 6px; padding: 4px 7px; font-size: 12px; }
        .action-menu { display: flex; justify-content: flex-end; gap: 6px; }
        .icon-action { width: 34px; height: 34px; padding: 0; display: inline-grid; place-items: center; border-radius: 8px; }
        .soft-success { background: #ecfdf3; color: #067647; }
        .soft-danger { background: #fff1f2; color: #c01048; }
        .soft-warning { background: #fffaeb; color: #b54708; }
        .bill-shell { max-width: 920px; margin: 0 auto; }
        .bill-header { background: linear-gradient(135deg, #1f2937, #111827); color: #fff; border-radius: 16px 16px 0 0; padding: 28px 32px; }
        .bill-body { padding: 28px 32px; }
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-area { margin: 0; }
            .content { max-width: none; padding: 0; }
            .card { box-shadow: none; border: 0; }
            body { background: #fff !important; }
            .bill-shell { max-width: none !important; border: 0 !important; border-radius: 0 !important; }
            .bill-header { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .table { font-size: 12px; }
            .bill-footer { page-break-inside: avoid; }
            .reference-billing .card { border-radius: 10px; }
            .reference-billing .form-control, .reference-billing .form-select { min-height: 40px; border-radius: 6px; }
            .reference-billing .table tbody td { padding: 9px 12px; border-color: #dfe5ec; }
            .reference-billing .table tbody tr { background: #fff; }
            .reference-billing .table thead th { background: #f4f7fb; color: #344054; font-size: 12px; text-transform: none; border-color: #dfe5ec; }
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); transition: transform .22s ease; }
            .sidebar.open { transform: translateX(0); }
            .main-area { margin-left: 0; }
            .mobile-menu { display: grid; }
            .topbar { padding: 0 18px; }
            .content { padding: 22px 18px 40px; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-bag-check-fill"></i></span>
            <span class="brand-name">RetailPro<span>Store Management</span></span>
        </a>
        <div class="nav-label">Workspace</div>
        <nav class="side-nav">
            <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span>Overview</span></a>
            <a class="side-link {{ request()->routeIs('billing') ? 'active' : '' }}" href="{{ route('billing') }}"><i class="bi bi-receipt-cutoff"></i><span>New Billing</span></a>
            <a class="side-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}"><i class="bi bi-bag-fill"></i><span>Orders</span></a>
            @if(auth()->user()?->isAdmin())
                <a class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-box-seam-fill"></i><span>Products</span></a>
                <a class="side-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}"><i class="bi bi-arrow-left-right"></i><span>Stock Ledger</span></a>
                <a class="side-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><i class="bi bi-people-fill"></i><span>Customers</span></a>
                <a class="side-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}"><i class="bi bi-person-badge-fill"></i><span>Employees</span></a>
            @else
                <a class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-box-seam-fill"></i><span>Products</span></a>
                <a class="side-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}"><i class="bi bi-arrow-left-right"></i><span>Stock Ledger</span></a>
                <a class="side-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><i class="bi bi-people-fill"></i><span>Customers</span></a>
            @endif
        </nav>
        <div class="sidebar-footer">
            <i class="bi bi-shield-check me-1"></i> Store system online
        </div>
    </aside>
    <div class="main-area">
        <header class="topbar">
            <button class="icon-button mobile-menu me-3" type="button" id="menuToggle"><i class="bi bi-list"></i></button>
            <div class="topbar-title">Store workspace<strong>@yield('title', 'Overview')</strong></div>
            <div class="topbar-actions">
                <a class="icon-button" href="{{ route('billing') }}" title="Create bill"><i class="bi bi-plus-lg"></i></a>
                <span class="avatar" title="{{ auth()->user()->name ?? 'User' }}">
                    {{ strtoupper(substr(auth()->user()->name ?? 'SB', 0, 2)) }}
                </span>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ms-1">
                        @csrf
                        <button class="icon-button border-0" title="Logout" type="submit"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                @endauth
            </div>
        </header>
        <main class="content">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('menuToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});

document.querySelectorAll('.content > .alert').forEach(alert => {
    window.setTimeout(() => {
        alert.classList.add('opacity-0');
        window.setTimeout(() => alert.remove(), 300);
    }, 6000);
});
</script>
@stack('scripts')
</body>
</html>
