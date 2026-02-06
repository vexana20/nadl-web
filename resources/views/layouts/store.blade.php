<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'NADL — Y2K Streetwear' }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    :root {
      --store-dark: #0a0a0a;
      --store-light: #fafafa;
      --store-accent: #c9a962;
      --store-accent-light: #e8d5a3;
    }
    body { font-family: 'Inter', system-ui, sans-serif; }
    
    .glass {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.1);
    }
    .glass-light {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(20px);
    }
    
    .gradient-text {
      background: linear-gradient(135deg, #c9a962 0%, #e8d5a3 50%, #c9a962 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .product-card {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .product-card:hover {
      transform: translateY(-8px);
    }
    .product-card:hover .product-image {
      transform: scale(1.05);
    }
    .product-card:hover .product-overlay {
      opacity: 1;
    }
    
    .product-image {
      transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .product-overlay {
      opacity: 0;
      transition: opacity 0.4s ease;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #c9a962 0%, #a88b45 100%);
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px -8px rgba(201, 169, 98, 0.5);
    }
    
    .nav-link {
      position: relative;
    }
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--store-accent);
      transition: width 0.3s ease;
    }
    .nav-link:hover::after {
      width: 100%;
    }
    
    .animate-float {
      animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }
    
    .animate-glow {
      animation: glow 3s ease-in-out infinite alternate;
    }
    @keyframes glow {
      from { box-shadow: 0 0 20px rgba(201, 169, 98, 0.2); }
      to { box-shadow: 0 0 40px rgba(201, 169, 98, 0.4); }
    }
  </style>
</head>

<body class="bg-[#0a0a0a] text-white min-h-screen">
  
  <!-- Animated Background -->
  <div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0a0a0a] via-[#1a1a1a] to-[#0a0a0a]"></div>
    <div class="absolute top-0 -left-1/4 w-1/2 h-1/2 bg-[#c9a962]/5 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-0 -right-1/4 w-1/2 h-1/2 bg-[#c9a962]/5 rounded-full blur-3xl animate-float" style="animation-delay: 3s"></div>
  </div>

  <!-- NAVBAR -->
  <header class="fixed top-0 left-0 right-0 z-50 glass">
    <div class="mx-auto max-w-7xl px-6 h-20 flex items-center justify-between">
      <!-- Logo -->
      <a href="{{ route('store.home') }}" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center">
          <span class="text-black font-black text-lg">N</span>
        </div>
        <span class="text-2xl font-black tracking-[0.3em] gradient-text">NADL</span>
      </a>

      <!-- Nav Links -->
      <nav class="hidden md:flex items-center gap-10">
        <a href="{{ route('store.home') }}" class="nav-link text-sm font-semibold tracking-wider uppercase text-white/90 hover:text-white">Shop</a>
        <a href="#new-drops" class="nav-link text-sm font-semibold tracking-wider uppercase text-white/90 hover:text-white">New Drops</a>
        <a href="#" class="nav-link text-sm font-semibold tracking-wider uppercase text-white/90 hover:text-white">Collections</a>
      </nav>

      <!-- Right Actions -->
      <div class="flex items-center gap-4">
        <!-- Search -->
        <form method="GET" action="{{ route('store.home') }}" class="hidden lg:block">
          <div class="relative">
            <input type="text" name="q" value="{{ request('q') }}" 
                   placeholder="Search products..."
                   class="w-52 rounded-full bg-white/10 border border-white/10 px-5 py-2.5 text-sm text-white placeholder-white/50 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
        </form>

        <!-- Cart -->
        @php $cartCount = count(session('cart', [])); @endphp
        <a href="{{ route('cart.index') }}" class="relative p-2 rounded-xl hover:bg-white/10 transition">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
          </svg>
          @if($cartCount > 0)
            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-[#c9a962] text-black text-xs font-bold flex items-center justify-center">
              {{ $cartCount }}
            </span>
          @endif
        </a>
      </div>
    </div>
  </header>

  <!-- Spacer for fixed header -->
  <div class="h-20"></div>

  <!-- PAGE CONTENT -->
  <main>
    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer class="mt-24 border-t border-white/10">
    <div class="mx-auto max-w-7xl px-6 py-16">
      <div class="grid md:grid-cols-4 gap-12">
        <!-- Brand -->
        <div class="md:col-span-2">
          <a href="{{ route('store.home') }}" class="inline-flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center">
              <span class="text-black font-black text-xl">N</span>
            </div>
            <span class="text-3xl font-black tracking-[0.3em] gradient-text">NADL</span>
          </a>
          <p class="text-white/60 max-w-sm leading-relaxed">
            Y2K Streetwear berbasis Indonesia. Gaya retro dengan sentuhan modern untuk generasi berani tampil beda.
          </p>
          
          <!-- Social -->
          <div class="flex gap-4 mt-8">
            <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#c9a962] hover:text-black transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#c9a962] hover:text-black transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#c9a962] hover:text-black transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
            </a>
          </div>
        </div>

        <!-- Links -->
        <div>
          <h4 class="font-bold text-white mb-6">Shop</h4>
          <ul class="space-y-3 text-white/60">
            <li><a href="#" class="hover:text-[#c9a962] transition">New Arrivals</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Best Sellers</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Croptops</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Jackets</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold text-white mb-6">Support</h4>
          <ul class="space-y-3 text-white/60">
            <li><a href="#" class="hover:text-[#c9a962] transition">Contact Us</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Size Guide</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Shipping Info</a></li>
            <li><a href="#" class="hover:text-[#c9a962] transition">Returns</a></li>
          </ul>
        </div>
      </div>

      <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
        <p class="text-white/40 text-sm">© {{ date('Y') }} NADL. All rights reserved.</p>
        <div class="flex gap-6 text-sm text-white/40">
          <a href="#" class="hover:text-white transition">Privacy Policy</a>
          <a href="#" class="hover:text-white transition">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

</body>
</html>
