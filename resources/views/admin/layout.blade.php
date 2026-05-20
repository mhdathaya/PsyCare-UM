<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Admin') — PsyCare UM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --admin-accent: #d63384;
            --admin-sidebar: #2b1030;
            --admin-topbar-h: 3.5rem;
        }
        html { -webkit-text-size-adjust: 100%; }
        body { background: #f8f9fc; min-height: 100vh; overflow-x: hidden; }
        .admin-shell { min-height: 100vh; }
        .admin-main { min-width: 0; flex: 1 1 auto; display: flex; flex-direction: column; }
        .sidebar {
            background: var(--admin-sidebar);
            min-height: 100vh;
            width: 100%;
        }
        .offcanvas.sidebar { --bs-offcanvas-width: min(100vw, 280px); }
        .sidebar .nav-link {
            color: rgba(255,255,255,.78);
            border-radius: .5rem;
            padding: .55rem .85rem;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link span { line-height: 1.3; }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active { color: #fff; background: rgba(214,51,132,.35); }
        .sidebar .nav-link.active { font-weight: 600; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #eee;
            min-height: var(--admin-topbar-h);
            position: sticky;
            top: 0;
            z-index: 1030;
            gap: .5rem;
        }
        .topbar-title {
            font-size: clamp(0.95rem, 3.5vw, 1.15rem);
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .admin-user-label {
            max-width: min(180px, 40vw);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .admin-content { flex: 1 1 auto; padding: 1rem; }
        @media (min-width: 768px) { .admin-content { padding: 1.25rem 1.5rem; } }
        @media (min-width: 1200px) { .admin-content { padding: 1.5rem; } }
        .admin-page-header {
            display: flex;
            flex-direction: column;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        @media (min-width: 576px) {
            .admin-page-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }
        .admin-page-header .admin-page-desc { margin-bottom: 0; }
        .admin-card {
            background: #fff;
            border-radius: .5rem;
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.06);
        }
        .admin-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .admin-table-wrap .table { margin-bottom: 0; }
        .admin-table-actions {
            white-space: nowrap;
            display: flex;
            flex-wrap: wrap;
            gap: .25rem;
            justify-content: flex-end;
        }
        @media (max-width: 575.98px) {
            .admin-table-actions .btn { padding: .2rem .45rem; font-size: .75rem; }
        }
        .admin-form-card {
            width: 100%;
            max-width: 100%;
        }
        @media (min-width: 992px) {
            .admin-form-card { max-width: 720px; }
        }
        .admin-form-card-wide {
            width: 100%;
            max-width: 100%;
        }
        @media (min-width: 1200px) {
            .admin-form-card-wide { max-width: 960px; }
        }
        .admin-toolbar .form-control,
        .admin-toolbar .btn { width: 100%; }
        @media (min-width: 576px) {
            .admin-toolbar .form-control { width: auto; min-width: 12rem; }
            .admin-toolbar .btn { width: auto; }
        }
        .pagination { flex-wrap: wrap; justify-content: center; gap: .25rem; }
        pre.admin-pre {
            overflow-x: auto;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }
        .btn-admin-primary {
            background-color: var(--admin-accent);
            border-color: var(--admin-accent);
            color: #fff;
        }
        .btn-admin-primary:hover {
            background-color: #b82a6f;
            border-color: #b82a6f;
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell d-flex flex-column flex-lg-row">
        <aside class="sidebar d-none d-lg-flex flex-column p-3 p-xl-4 flex-shrink-0" style="width: 260px;">
            @include('admin.partials.sidebar-nav')
        </aside>

        <div class="offcanvas offcanvas-start sidebar text-bg-dark" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <h2 class="offcanvas-title h5 text-white" id="adminSidebarLabel">Menu Admin</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                @include('admin.partials.sidebar-nav')
            </div>
        </div>

        <div class="admin-main w-100">
            <header class="topbar d-flex align-items-center px-3 px-md-4 py-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none flex-shrink-0 me-2" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 mb-0 text-secondary topbar-title flex-grow-1">@yield('title', 'Dashboard')</h1>
                <span class="text-muted small admin-user-label flex-shrink-0" title="{{ session('admin_user_name') }}">
                    {{ session('admin_user_name') }}
                </span>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success py-2 mb-3">{{ session('success') }}</div>
                @endif
                @if (session('failed'))
                    <div class="alert alert-danger py-2 mb-3">{{ session('failed') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('#adminSidebar .nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                var el = document.getElementById('adminSidebar');
                if (el && window.bootstrap) {
                    bootstrap.Offcanvas.getOrCreateInstance(el).hide();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
