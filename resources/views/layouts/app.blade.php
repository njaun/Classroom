<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Classroom') — IPB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f0f0f;
            --surface:   #1a1a1a;
            --surface2:  #222222;
            --border:    #2e2e2e;
            --text:      #e8e8e8;
            --muted:     #888;
            --accent:    #e8e8e8;
            --danger:    #ef4444;
            --success:   #22c55e;
            --warning:   #f59e0b;
            --radius:    8px;
        }

        html, body { height: 100%; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 15px;
            line-height: 1.6;
        }

        a { color: inherit; text-decoration: none; }

        /* Layout */
        .app-wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 24px 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 0 20px 28px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.03em;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }
        .sidebar-logo span { color: var(--muted); font-weight: 300; }

        .nav-section { padding: 0 12px; margin-bottom: 4px; }
        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            padding: 4px 8px;
            margin-bottom: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: var(--radius);
            color: var(--muted);
            font-size: 14px;
            font-weight: 400;
            transition: all .15s;
        }
        .nav-item:hover { color: var(--text); background: var(--surface2); }
        .nav-item.active { color: var(--text); background: var(--surface2); font-weight: 500; }
        .nav-icon { width: 16px; height: 16px; flex-shrink: 0; }

        .sidebar-bottom {
            margin-top: auto;
            padding: 16px 12px 0;
            border-top: 1px solid var(--border);
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: var(--radius);
        }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .user-info { min-width: 0; }
        .user-name { font-size: 13px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 11px; color: var(--muted); text-transform: capitalize; }

        /* Main */
        .main-content {
            margin-left: 240px;
            flex: 1;
            min-height: 100vh;
        }

        .page-header {
            padding: 32px 40px 0;
            margin-bottom: 32px;
        }
        .page-title { font-size: 26px; font-weight: 600; letter-spacing: -0.03em; }
        .page-subtitle { color: var(--muted); font-size: 14px; margin-top: 4px; }

        .page-body { padding: 0 40px 48px; }

        /* Cards */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
        }
        .card + .card { margin-top: 16px; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: opacity .15s, background .15s;
            text-decoration: none;
        }
        .btn:hover { opacity: .85; }
        .btn-primary { background: var(--text); color: var(--bg); }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-sm { padding: 5px 10px; font-size: 13px; }
        .btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); background: var(--surface2); opacity: 1; }

        /* Form elements */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--muted); letter-spacing: 0.01em; }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            padding: 9px 12px;
            outline: none;
            transition: border-color .15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #555;
        }
        .form-textarea { resize: vertical; min-height: 100px; }
        .form-select { appearance: none; cursor: pointer; }
        .form-error { color: var(--danger); font-size: 12px; margin-top: 4px; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 14px;
            margin-bottom: 20px;
        }
        .alert-success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.25); color: var(--success); }
        .alert-error   { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.25);  color: var(--danger); }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .badge-admin   { background: rgba(239,68,68,.15);   color: var(--danger); }
        .badge-teacher { background: rgba(245,158,11,.15);  color: var(--warning); }
        .badge-student { background: rgba(34,197,94,.15);   color: var(--success); }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.07em; color: var(--muted); padding: 0 12px 10px; font-weight: 500; }
        td { padding: 12px; border-top: 1px solid var(--border); font-size: 14px; vertical-align: middle; }
        tr:hover td { background: var(--surface2); }

        /* Class grid */
        .class-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
        .class-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: border-color .15s;
            cursor: pointer;
        }
        .class-card:hover { border-color: #444; }
        .class-card-header { height: 80px; display: flex; align-items: flex-end; padding: 14px; }
        .class-card-name { font-size: 16px; font-weight: 600; line-height: 1.3; }
        .class-card-body { padding: 14px; }
        .class-card-meta { font-size: 12px; color: var(--muted); display: flex; gap: 12px; }

        /* Mono code */
        .code-chip {
            font-family: 'DM Mono', monospace;
            font-size: 20px;
            letter-spacing: 0.1em;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 24px;
            display: inline-block;
        }

        /* Divider */
        .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

        /* Flex helpers */
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }
        .mt-6 { margin-top: 24px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        .text-muted { color: var(--muted); }
        .text-sm { font-size: 13px; }
        .text-xs { font-size: 11px; }
        .font-mono { font-family: 'DM Mono', monospace; }
        .font-semibold { font-weight: 600; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .2s; z-index: 100; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .page-header, .page-body { padding-left: 20px; padding-right: 20px; }
            .class-grid { grid-template-columns: 1fr; }
            .mobile-menu-btn { display: flex; }
            table { display: block; overflow-x: auto; }
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 16px; left: 16px;
            z-index: 200;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 8px;
            cursor: pointer;
            color: var(--text);
        }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.6);
            z-index: 99;
        }
        @media (max-width: 768px) { .sidebar-overlay.open { display: block; } }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-wrapper">
    <button class="mobile-menu-btn" id="menuBtn" aria-label="Menu">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div class="sidebar-overlay" id="overlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">IPB <span>Classroom</span></div>

        <div class="nav-section">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>

            @if(auth()->user()->isStudent())
            <a href="{{ route('classes.join') }}" class="nav-item {{ request()->routeIs('classes.join') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                Join Class
            </a>
            @endif

            @if(auth()->user()->isTeacher())
            <a href="{{ route('classes.create') }}" class="nav-item {{ request()->routeIs('classes.create') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                New Class
            </a>
            @endif

            <a href="{{ route('profile.show') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Profile
            </a>

            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                Admin
            </a>
            @endif
        </div>

        <div class="sidebar-bottom">
            <div class="user-chip">
                <img src="{{ auth()->user()->avatar_url }}" alt="avatar" class="user-avatar">
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
                @csrf
                <button type="submit" class="nav-item" style="width:100%; background:none; border:none; cursor:pointer; text-align:left;">
                    <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
        <div style="position:fixed;top:20px;right:20px;z-index:999;">
            <div class="alert alert-success" style="min-width:240px;">{{ session('success') }}</div>
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    const btn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggle() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    }
    btn?.addEventListener('click', toggle);
    overlay?.addEventListener('click', toggle);

    // Auto-hide flash
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            if (el.closest('[style*="position:fixed"]')) el.closest('[style*="position:fixed"]').remove();
        });
    }, 3000);
</script>
@stack('scripts')
</body>
</html>
