<!doctype html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('adminTheme') !== 'light', sidebarOpen: true, mobileMenuOpen: false }" 
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin NADL')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --nadl-accent: #c9a962;
            --nadl-accent-dark: #a88b45;
        }
        
        /* Light Theme (default) */
        html {
            --nadl-bg: #f5f5f7;
            --nadl-surface: #ffffff;
            --nadl-surface-2: #f0f0f2;
            --nadl-border: rgba(0,0,0,0.1);
            --nadl-text: #1a1a1a;
            --nadl-text-muted: #666666;
            --nadl-text-dim: #999999;
        }
        
        /* Dark Theme */
        html.dark {
            --nadl-bg: #0a0a0a;
            --nadl-surface: #141414;
            --nadl-surface-2: #1a1a1a;
            --nadl-border: rgba(255,255,255,0.08);
            --nadl-text: #ffffff;
            --nadl-text-muted: #a0a0a0;
            --nadl-text-dim: #707070;
        }
        
        * { font-family: 'Inter', system-ui, sans-serif; }
        
        body {
            background: var(--nadl-bg);
            color: var(--nadl-text);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(201,169,98,0.3); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(201,169,98,0.5); }
        
        .glass-card {
            background: var(--nadl-surface);
            border: 1px solid var(--nadl-border);
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            border-color: rgba(201,169,98,0.3);
            box-shadow: 0 10px 40px -10px rgba(201,169,98,0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #c9a962, #e8d5a3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .sidebar-link {
            transition: all 0.2s ease;
            position: relative;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 60%;
            background: linear-gradient(180deg, #c9a962, #a88b45);
            border-radius: 0 4px 4px 0;
            transition: width 0.2s ease;
        }
        
        .dark .sidebar-link:hover {
            background: rgba(201,169,98,0.1);
        }
        
        :root:not(.dark) .sidebar-link:hover {
            background: rgba(201,169,98,0.1);
        }
        
        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(201,169,98,0.15), rgba(201,169,98,0.05));
        }
        
        .sidebar-link.active::before {
            width: 4px;
        }
        
        .stat-card {
            background: var(--nadl-surface);
            border: 1px solid var(--nadl-border);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(201,169,98,0.15);
            border-color: rgba(201,169,98,0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #c9a962 0%, #a88b45 100%);
            color: #000;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -8px rgba(201,169,98,0.5);
        }
        
        .notification-dot {
            animation: pulse-dot 2s infinite;
        }
        
        @keyframes pulse-dot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }
        
        .dark .sidebar-gradient {
            background: linear-gradient(180deg, #0a0a0a, #0f0f0f, #141414);
        }
        
        :root:not(.dark) .sidebar-gradient {
            background: linear-gradient(180deg, #ffffff, #fafafa, #f5f5f5);
        }
        
        /* Form styling */
        select option {
            background: var(--nadl-surface);
            color: var(--nadl-text);
        }
        
        /* Dashboard entrance animation */
        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-entrance {
            animation: fadeSlideIn 0.5s ease-out forwards;
        }
        
        .animate-entrance-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-entrance-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-entrance-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-entrance-delay-4 { animation-delay: 0.4s; opacity: 0; }
        
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
        
        /* Submenu styles */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .submenu.open {
            max-height: 200px;
        }
        
        /* Mobile responsive */
        @media (max-width: 1024px) {
            .sidebar-overlay {
                background: rgba(0,0,0,0.5);
                transition: opacity 0.3s ease;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    
    <!-- Animated Background (Dark Mode Only) -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" x-show="darkMode">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0a0a0a] via-[#0f0f0f] to-[#0a0a0a]"></div>
        <div class="absolute top-0 -left-40 w-[500px] h-[500px] bg-[#c9a962]/8 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-0 -right-40 w-[400px] h-[400px] bg-[#c9a962]/6 rounded-full blur-[100px] animate-pulse" style="animation-delay: 1s"></div>
    </div>

    <div class="flex min-h-screen">
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

        <!-- SIDEBAR -->
        <aside :class="{ 'translate-x-0': mobileMenuOpen, '-translate-x-full lg:translate-x-0': !mobileMenuOpen }"
               class="fixed left-0 top-0 h-full w-64 z-50 sidebar-gradient border-r transition-transform duration-300 lg:translate-x-0"
               :style="{ borderColor: 'var(--nadl-border)' }">
            
            <!-- Logo -->
            <div class="p-6 border-b" :style="{ borderColor: 'var(--nadl-border)' }">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center shadow-lg shadow-[#c9a962]/25 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent"></div>
                        <span class="text-xl font-black text-black relative z-10">N</span>
                    </div>
                    <div>
                        <div class="font-bold tracking-wide" :class="darkMode ? 'text-white' : 'text-gray-900'">NADL</div>
                        <div class="text-xs font-medium text-[#c9a962]">Admin Panel</div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1.5 mt-2 overflow-y-auto" style="max-height: calc(100vh - 240px);">
                <div class="text-[10px] uppercase tracking-[0.2em] font-semibold px-4 mb-4" style="color: var(--nadl-text-dim)">Menu Utama</div>
                
                @php
                    $isDashboard = request()->routeIs('admin.dashboard');
                    $isProducts  = request()->routeIs('admin.products.*');
                    $isCategories = request()->routeIs('admin.categories.*');
                    $isBrands = request()->routeIs('admin.brands.*');
                    $isInventory = request()->routeIs('admin.inventory.*');
                    $isOrders    = request()->routeIs('admin.orders.*');
                    $isSettings  = request()->routeIs('admin.settings.*');
                    $isProfile   = request()->routeIs('admin.profile.*');
                    $pendingCount = \App\Models\Order::where('status', 'pending')->count();
                    $unreadNotifications = \App\Models\AdminNotification::unread()->count();
                @endphp

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ $isDashboard ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl"
                   :class="darkMode ? 'text-white/70 hover:text-white' : 'text-gray-600 hover:text-gray-900'">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition"
                         :class="'{{ $isDashboard }}' === '1' ? 'bg-[#c9a962]/20' : (darkMode ? 'bg-white/5' : 'bg-gray-100')">
                        <svg class="w-5 h-5" :class="'{{ $isDashboard }}' === '1' ? 'text-[#c9a962]' : (darkMode ? 'text-white/50' : 'text-gray-400')" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Orders -->
                <a href="{{ route('admin.orders.index') }}"
                   class="sidebar-link {{ $isOrders ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl"
                   :class="darkMode ? 'text-white/70 hover:text-white' : 'text-gray-600 hover:text-gray-900'">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition relative"
                         :class="'{{ $isOrders }}' === '1' ? 'bg-[#c9a962]/20' : (darkMode ? 'bg-white/5' : 'bg-gray-100')">
                        <svg class="w-5 h-5" :class="'{{ $isOrders }}' === '1' ? 'text-[#c9a962]' : (darkMode ? 'text-white/50' : 'text-gray-400')" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        @if($pendingCount > 0)
                        <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-amber-400 notification-dot"></span>
                        @endif
                    </div>
                    <span class="font-medium flex-1">Pesanan</span>
                    @if($pendingCount > 0)
                        <span class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-gradient-to-r from-amber-400 to-orange-400 text-black shadow-lg shadow-amber-500/25">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <!-- Products (Dropdown) -->
                <div x-data="{ open: {{ ($isProducts || $isCategories || $isBrands || $isInventory) ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="sidebar-link w-full {{ ($isProducts || $isCategories || $isBrands || $isInventory) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl"
                            :class="darkMode ? 'text-white/70 hover:text-white' : 'text-gray-600 hover:text-gray-900'">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center transition"
                             :class="({{ ($isProducts || $isCategories || $isBrands || $isInventory) ? 'true' : 'false' }}) ? 'bg-[#c9a962]/20' : (darkMode ? 'bg-white/5' : 'bg-gray-100')">
                            <svg class="w-5 h-5" :class="({{ ($isProducts || $isCategories || $isBrands || $isInventory) ? 'true' : 'false' }}) ? 'text-[#c9a962]' : (darkMode ? 'text-white/50' : 'text-gray-400')" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="font-medium flex-1 text-left">Produk</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <div x-show="open" x-collapse class="ml-12 mt-1 space-y-1">
                        <a href="{{ route('admin.products.index') }}" 
                           class="block px-4 py-2 rounded-lg text-sm transition {{ $isProducts ? 'text-[#c9a962] font-medium' : '' }}"
                           :class="darkMode ? 'text-white/60 hover:text-white hover:bg-white/5' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-100'">
                            Semua Produk
                        </a>
                        <a href="{{ route('admin.categories.index') }}" 
                           class="block px-4 py-2 rounded-lg text-sm transition {{ $isCategories ? 'text-[#c9a962] font-medium' : '' }}"
                           :class="darkMode ? 'text-white/60 hover:text-white hover:bg-white/5' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-100'">
                            Kategori
                        </a>
                        <a href="{{ route('admin.inventory.index') }}" 
                           class="block px-4 py-2 rounded-lg text-sm transition {{ $isInventory ? 'text-[#c9a962] font-medium' : '' }}"
                           :class="darkMode ? 'text-white/60 hover:text-white hover:bg-white/5' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-100'">
                            Inventori
                        </a>
                        <a href="{{ route('admin.brands.index') }}" 
                           class="block px-4 py-2 rounded-lg text-sm transition {{ $isBrands ? 'text-[#c9a962] font-medium' : '' }}"
                           :class="darkMode ? 'text-white/60 hover:text-white hover:bg-white/5' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-100'">
                            Brand
                        </a>
                    </div>
                </div>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}"
                   class="sidebar-link {{ $isSettings ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl"
                   :class="darkMode ? 'text-white/70 hover:text-white' : 'text-gray-600 hover:text-gray-900'">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition"
                         :class="'{{ $isSettings }}' === '1' ? 'bg-[#c9a962]/20' : (darkMode ? 'bg-white/5' : 'bg-gray-100')">
                        <svg class="w-5 h-5" :class="'{{ $isSettings }}' === '1' ? 'text-[#c9a962]' : (darkMode ? 'text-white/50' : 'text-gray-400')" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Pengaturan</span>
                </a>

                <div class="text-[10px] uppercase tracking-[0.2em] font-semibold px-4 mt-8 mb-4" style="color: var(--nadl-text-dim)">Aksi Cepat</div>

                <a href="{{ route('admin.products.create') }}"
                   class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Produk</span>
                </a>

                <a href="{{ route('store.home') }}" target="_blank"
                   class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl border mt-2 transition"
                   :class="darkMode ? 'border-[#c9a962]/20 text-white/60 hover:text-[#c9a962] hover:border-[#c9a962]/40 hover:bg-[#c9a962]/5' : 'border-gray-200 text-gray-500 hover:text-[#c9a962] hover:border-[#c9a962]/40 hover:bg-[#c9a962]/5'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span class="font-medium">Lihat Toko</span>
                </a>
            </nav>

            <!-- User Profile -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t" 
                 :class="darkMode ? 'bg-black/30 border-[#c9a962]/10' : 'bg-white/80 border-gray-200'"
                 style="backdrop-filter: blur(10px);">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.profile.edit') }}" class="w-11 h-11 rounded-full bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center shadow-lg shadow-[#c9a962]/20 relative overflow-hidden hover:scale-105 transition">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent"></div>
                        <span class="text-sm font-bold text-black relative z-10">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    </a>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold truncate" :class="darkMode ? 'text-white' : 'text-gray-900'">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-xs truncate" style="color: var(--nadl-text-dim)">{{ Auth::user()->email ?? 'admin@nadl.id' }}</div>
                    </div>
                    <a href="{{ route('logout') }}" 
                       class="p-2.5 rounded-xl transition group"
                       :class="darkMode ? 'hover:bg-[#c9a962]/10 text-white/40 hover:text-[#c9a962]' : 'hover:bg-gray-100 text-gray-400 hover:text-[#c9a962]'"
                       title="Logout">
                        <svg class="w-5 h-5 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 lg:ml-64 p-4 lg:p-8 min-h-screen">
            <!-- Top Bar -->
            <div class="flex items-center justify-between mb-8">
                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = true" class="lg:hidden p-2 rounded-xl transition"
                        :class="darkMode ? 'bg-white/5 text-white hover:bg-white/10' : 'bg-gray-100 text-gray-900 hover:bg-gray-200'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <div class="hidden lg:block">
                    <h1 class="text-2xl font-bold" :class="darkMode ? 'text-white' : 'text-gray-900'">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-sm mt-1" style="color: var(--nadl-text-dim)">@yield('page-subtitle', 'Selamat datang di panel admin NADL')</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Notifications -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="relative p-2 rounded-xl transition"
                                :class="darkMode ? 'bg-white/5 text-white/70 hover:bg-white/10 hover:text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            @if($unreadNotifications > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-red-500 text-white text-xs font-bold flex items-center justify-center">
                                {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                            </span>
                            @endif
                        </button>
                        
                        <!-- Notification Dropdown -->
                        <div x-show="open" @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-80 rounded-2xl shadow-xl z-50 p-4"
                             :class="darkMode ? 'bg-[#1a1a1a] border border-white/10' : 'bg-white border border-gray-200'">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold" :class="darkMode ? 'text-white' : 'text-gray-900'">Notifikasi</h3>
                                <a href="{{ route('admin.notifications.index') }}" class="text-xs text-[#c9a962] hover:underline">Lihat Semua</a>
                            </div>
                            <div class="space-y-2 max-h-64 overflow-y-auto">
                                @php $recentNotifications = \App\Models\AdminNotification::latest()->limit(5)->get(); @endphp
                                @forelse($recentNotifications as $notif)
                                <div class="p-3 rounded-xl transition {{ $notif->is_read ? '' : (App::make('request')->attributes->get('darkMode') ? 'bg-[#c9a962]/10' : 'bg-amber-50') }}"
                                     :class="darkMode ? 'hover:bg-white/5' : 'hover:bg-gray-50'">
                                    <div class="text-sm font-medium" :class="darkMode ? 'text-white' : 'text-gray-900'">{{ $notif->title }}</div>
                                    <div class="text-xs mt-1" style="color: var(--nadl-text-dim)">{{ Str::limit($notif->message, 50) }}</div>
                                    <div class="text-xs mt-1 text-[#c9a962]">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                                @empty
                                <div class="py-8 text-center" style="color: var(--nadl-text-dim)">
                                    <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <span class="text-sm">Tidak ada notifikasi</span>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Dark/Light Mode Toggle -->
                    <button @click="darkMode = !darkMode; localStorage.setItem('adminTheme', darkMode ? 'dark' : 'light')"
                            class="p-2 rounded-xl transition"
                            :class="darkMode ? 'bg-white/5 text-white/70 hover:bg-white/10 hover:text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900'"
                            :title="darkMode ? 'Aktifkan Mode Terang' : 'Aktifkan Mode Gelap'">
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <!-- Device Preview Toggle -->
                    <div x-data="{ previewOpen: false, previewMode: 'desktop' }" class="relative hidden lg:block">
                        <button @click="previewOpen = !previewOpen" 
                                class="p-2 rounded-xl transition flex items-center gap-2"
                                :class="darkMode ? 'bg-white/5 text-white/70 hover:bg-white/10 hover:text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900'"
                                title="Pratinjau Responsif">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                        
                        <!-- Preview Dropdown -->
                        <div x-show="previewOpen" @click.away="previewOpen = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-48 rounded-2xl shadow-xl z-50 p-2"
                             :class="darkMode ? 'bg-[#1a1a1a] border border-white/10' : 'bg-white border border-gray-200'">
                            <div class="text-xs uppercase tracking-wider font-semibold px-3 py-2" style="color: var(--nadl-text-dim)">Pratinjau Perangkat</div>
                            
                            <a href="{{ route('admin.preview.index') }}?device=mobile" 
                               class="flex items-center gap-3 px-3 py-2 rounded-xl transition"
                               :class="darkMode ? 'hover:bg-white/5 text-white/70 hover:text-white' : 'hover:bg-gray-50 text-gray-600 hover:text-gray-900'">
                                <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm font-medium">Mobile (375px)</span>
                            </a>
                            
                            <a href="{{ route('admin.preview.index') }}?device=tablet" 
                               class="flex items-center gap-3 px-3 py-2 rounded-xl transition"
                               :class="darkMode ? 'hover:bg-white/5 text-white/70 hover:text-white' : 'hover:bg-gray-50 text-gray-600 hover:text-gray-900'">
                                <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm font-medium">Tablet (768px)</span>
                            </a>
                            
                            <a href="{{ route('admin.preview.index') }}?device=desktop" 
                               class="flex items-center gap-3 px-3 py-2 rounded-xl transition"
                               :class="darkMode ? 'hover:bg-white/5 text-white/70 hover:text-white' : 'hover:bg-gray-50 text-gray-600 hover:text-gray-900'">
                                <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm font-medium">Desktop (100%)</span>
                            </a>
                            
                            <div class="border-t my-2" style="border-color: var(--nadl-border)"></div>
                            
                            <a href="{{ route('store.home') }}" target="_blank"
                               class="flex items-center gap-3 px-3 py-2 rounded-xl transition"
                               :class="darkMode ? 'hover:bg-white/5 text-white/70 hover:text-white' : 'hover:bg-gray-50 text-gray-600 hover:text-gray-900'">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                <span class="text-sm font-medium">Buka Store</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Date (Desktop only) -->
                    <div class="hidden lg:block text-right">
                        <div class="text-sm font-semibold" :class="darkMode ? 'text-white' : 'text-gray-900'">{{ now()->translatedFormat('l') }}</div>
                        <div class="text-xs" style="color: var(--nadl-text-dim)">{{ now()->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Mobile Page Title -->
            <div class="lg:hidden mb-6">
                <h1 class="text-xl font-bold" :class="darkMode ? 'text-white' : 'text-gray-900'">@yield('page-title', 'Dashboard')</h1>
                <p class="text-sm mt-1" style="color: var(--nadl-text-dim)">@yield('page-subtitle', 'Selamat datang di panel admin NADL')</p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 px-5 py-4 text-emerald-400 flex items-center gap-3 animate-fade-in">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl bg-red-500/10 border border-red-500/20 px-5 py-4 text-red-400 flex items-center gap-3 animate-fade-in">
                    <div class="w-10 h-10 rounded-xl bg-red-500/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
