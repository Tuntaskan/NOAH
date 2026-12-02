<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Bureau of the World'))</title>
    <style>
        :root { --bg: #10141a; --card: #1a212b; --line: #2a3444; --text: #e6edf3; --muted: #8b98a9; --accent: #4c8dff; --danger: #ff5c6c; --success: #3ecf8e; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--text); font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 14px 24px; border-bottom: 1px solid var(--line); background: var(--card); }
        .brand { font-weight: 700; letter-spacing: .5px; }
        .topbar nav { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .muted { color: var(--muted); }
        .inline { display: inline; }
        .link-btn { background: none; border: none; color: var(--accent); cursor: pointer; font: inherit; padding: 0; }
        .link-btn:hover { text-decoration: underline; }
        .container { max-width: 420px; margin: 48px auto; padding: 0 20px; }
        .container.wide { max-width: 720px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 10px; padding: 24px; }
        h1 { font-size: 20px; margin: 0 0 20px; }
        label { display: block; font-size: 13px; color: var(--muted); margin: 14px 0 6px; }
        input[type="text"], input[type="username"], input[type="password"], input[type="email"] { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--line); background: #0e131a; color: var(--text); font: inherit; }
        input:focus { outline: none; border-color: var(--accent); }
        button.primary { width: 100%; margin-top: 20px; padding: 11px; border: none; border-radius: 8px; background: var(--accent); color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        button.primary:hover { filter: brightness(1.1); }
        .alt { margin-top: 16px; font-size: 14px; color: var(--muted); text-align: center; }
        .error { color: var(--danger); font-size: 13px; margin-top: 6px; }
        .alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .alert.success { background: rgba(62, 207, 142, .12); border: 1px solid var(--success); color: var(--success); }
        .meta { font-size: 14px; color: var(--muted); line-height: 1.7; }
        .meta strong { color: var(--text); }
        .checkbox { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-size: 13px; color: var(--muted); }
        hr { border: none; border-top: 1px solid var(--line); margin: 22px 0; }
    </style>
</head>
<body>
    <header class="topbar">
        <span class="brand">{{ config('app.name', 'Bureau of the World') }}</span>
        <nav>
            @auth
                <span class="muted">{{ auth()->user()->username }} &middot; {{ auth()->user()->role->name ?? 'No role' }}</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('profile') }}">Profile</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main class="container @yield('container-class')">
        @if (session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
