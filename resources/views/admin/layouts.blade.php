<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NADL Admin')</title>

    {{-- WAJIB AGAR TAILWIND AKTIF --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#D1FAE5]/40 min-h-screen">

    {{-- TOPBAR --}}
    <div class="h-14 bg-white border-b border-black/10 flex items-center justify-between px-6">
        <strong class="tracking-wide">NADL Admin</strong>

        <form method="POST" action="/logout">
            @csrf
            <button
                class="px-4 py-2 rounded-lg bg-[#4A2C2A] text-white text-sm font-semibold hover:opacity-90">
                Logout
            </button>
        </form>
    </div>

    <div class="flex min-h-[calc(100vh-56px)]">

        {{-- SIDEBAR --}}
        <aside class="w-56 bg-white border-r border-black/10 p-4 space-y-2">
            <a href="{{ route('admin.products.index') }}"
               class="block px-4 py-2 rounded-lg font-semibold text-black/80 hover:bg-black/5">
                📦 Products
            </a>
        </aside>

        {{-- CONTENT --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>



{{--  <!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NADL Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background:#f6f6f6; }
        .topbar { background:#fff; padding:14px 20px; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; }
        .wrap { display:flex; min-height: calc(100vh - 52px); }
        .sidebar { width:220px; background:#fff; border-right:1px solid #ddd; padding:16px; }
        .sidebar a { display:block; padding:10px 12px; border-radius:8px; color:#111; text-decoration:none; margin-bottom:6px; }
        .sidebar a:hover { background:#f0f0f0; }
        .content { flex:1; padding:22px; }
        .card { background:#fff; border:1px solid #ddd; border-radius:12px; padding:16px; }
        .btn { display:inline-block; padding:10px 12px; border-radius:10px; text-decoration:none; border:1px solid #222; color:#222; background:#fff; }
        .btn-primary { background:#222; color:#fff; }
        .btn-danger { background:#c0392b; border-color:#c0392b; color:#fff; }
        table { width:100%; border-collapse:collapse; margin-top:12px; }
        th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
        th { background:#fafafa; }
        .alert { padding:10px 12px; border-radius:10px; background:#e8fff0; border:1px solid #b7f0c7; margin-bottom:12px; }
        .form-group { margin-bottom:12px; }
        .form-group label { display:block; font-weight:600; margin-bottom:6px; }
        .form-control { width:100%; padding:10px; border:1px solid #ddd; border-radius:10px; }
        .row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    </style>
</head>
<body>
<div class="topbar">
    <strong>NADL Admin</strong>
    <form method="POST" action="/logout">
        @csrf
        <button class="btn" type="submit">Logout</button>
    </form>
</div>

<div class="wrap">
    <div class="sidebar">
        <a href="{{ route('admin.products.index') }}">Products</a>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>
</body>
</html>
--}}
