<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin NADL')</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 16px">

    <div style="margin-bottom: 16px;">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.products.index') }}">Produk</a> |
        <a href="/logout-dev">Logout</a>
    </div>

    <hr>

    @yield('content')

</body>
</html>
