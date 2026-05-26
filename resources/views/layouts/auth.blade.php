<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IPB Classroom')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f0f0f; --surface: #1a1a1a; --surface2: #222;
            --border: #2e2e2e; --text: #e8e8e8; --muted: #888;
            --danger: #ef4444; --radius: 8px;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-box { width: 100%; max-width: 400px; }
        .auth-logo { font-size: 20px; font-weight: 600; letter-spacing: -0.03em; margin-bottom: 32px; color: var(--text); }
        .auth-logo span { color: var(--muted); font-weight: 300; }
        .auth-title { font-size: 22px; font-weight: 600; letter-spacing: -0.02em; margin-bottom: 6px; }
        .auth-subtitle { color: var(--muted); font-size: 14px; margin-bottom: 32px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; color: var(--muted); margin-bottom: 6px; font-weight: 500; }
        .form-input { width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: var(--radius); color: var(--text); font-family: inherit; font-size: 14px; padding: 10px 12px; outline: none; transition: border-color .15s; }
        .form-input:focus { border-color: #555; }
        .form-error { color: var(--danger); font-size: 12px; margin-top: 4px; }
        .btn-full { width: 100%; padding: 11px; background: var(--text); color: var(--bg); border: none; border-radius: var(--radius); font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity .15s; margin-top: 8px; }
        .btn-full:hover { opacity: .85; }
        .auth-link { margin-top: 20px; text-align: center; font-size: 13px; color: var(--muted); }
        .auth-link a { color: var(--text); }
    </style>
</head>
<body>
<div class="auth-box">
    <div class="auth-logo">IPB <span>Classroom</span></div>
    @yield('content')
</div>
</body>
</html>
