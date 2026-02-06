<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin NADL')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r">
            <div class="p-4 font-bold text-xl">NADL Admin</div>
            <nav class="px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-100">Dashboard</a>

                <a href="{{ route('admin.products.index') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-100">Products</a>
            </nav>
        </aside>

        <main class="flex-1 p-6">
            <div class="mb-4">
                <h1 class="text-2xl font-semibold">@yield('page_title')</h1>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
