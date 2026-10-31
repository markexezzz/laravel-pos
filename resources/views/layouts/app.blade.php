<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Home' }} | {{ config('app.name') }}</title>
    <style>
        :root { --brand:#1f4e79; --bg:#f4f6f9; --text:#1c2733; --muted:#6b7785; --line:#dde3ea; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); }
        nav { background:var(--brand); display:flex; flex-wrap:wrap; align-items:center; gap:.25rem; padding:.75rem 1.5rem; }
        nav .brand { color:#fff; font-weight:700; margin-right:1.5rem; text-decoration:none; }
        nav a.link { color:#dbe8f5; text-decoration:none; padding:.4rem .8rem; border-radius:6px; }
        nav a.link:hover { background:rgba(255,255,255,.15); }
        nav a.link.active { background:#fff; color:var(--brand); font-weight:600; }
        main { max-width:960px; margin:2rem auto; padding:0 1.5rem; }
        .card { background:#fff; border:1px solid var(--line); border-radius:10px; padding:1.5rem; }
        h1 { margin-top:0; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:.65rem .75rem; border-bottom:1px solid var(--line); }
        th { background:#eef2f7; font-size:.85rem; text-transform:uppercase; letter-spacing:.03em; color:var(--muted); }
        .badge { padding:.15rem .6rem; border-radius:999px; font-size:.8rem; }
        .badge.active { background:#dcf5e4; color:#146c2e; }
        .badge.inactive { background:#fde2e2; color:#9b1c1c; }
        .btn { display:inline-block; margin:.25rem .5rem .25rem 0; padding:.55rem 1rem; background:var(--brand); color:#fff; border-radius:6px; text-decoration:none; }
        footer { text-align:center; color:var(--muted); padding:2rem 0; font-size:.85rem; }
        @media (max-width:600px){ .table-wrap{ overflow-x:auto; } }
    </style>
</head>
<body>
    <nav>
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <a class="link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        <a class="link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
        <a class="link {{ request()->routeIs('customers') ? 'active' : '' }}" href="{{ route('customers') }}">Customer Accounts</a>
        <a class="link {{ request()->routeIs('users') ? 'active' : '' }}" href="{{ route('users') }}">User Accounts</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>IT0049 &ndash; Web System Technologies &middot; TFA5 &middot; Laravel {{ app()->version() }}</footer>
</body>
</html>
