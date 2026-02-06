<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'NADL' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#EFE6DC] text-[#2B1B12]">

  <!-- Navbar -->
  <header class="sticky top-0 z-50 bg-white/70 backdrop-blur border-b border-black/5">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="/" class="flex items-center gap-2 font-bold tracking-wide">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#2B1B12] text-[#F7F2EA]">N</span>
        <span>NADL</span>
      </a>

      <nav class="flex items-center gap-4 text-sm">
        <a href="/" class="hover:opacity-70">Shop</a>
        <a href="/cart" class="hover:opacity-70">Cart</a>
      </nav>

      <a href="/cart" class="px-4 py-2 rounded-xl bg-[#2B1B12] text-[#F7F2EA] text-sm hover:opacity-90">
        Checkout
      </a>
    </div>
  </header>

  <!-- Content -->
  <main class="max-w-6xl mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-6 p-4 rounded-2xl bg-white border border-black/10">
        <p class="text-sm">{{ session('success') }}</p>
      </div>
    @endif

    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="border-t border-black/5 bg-white/60">
    <div class="max-w-6xl mx-auto px-4 py-6 text-sm opacity-70">
      © {{ date('Y') }} NADL — Y2K Streetwear
    </div>
  </footer>

</body>
</html>
