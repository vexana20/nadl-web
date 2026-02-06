@extends('admin.layouts.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan performa toko anda')

@section('content')
@php
  $totalProducts = $totalProducts ?? 0;
  $lowStockCount = $lowStockCount ?? 0;
  $totalOrders   = $totalOrders ?? 0;
  $pendingOrders = $pendingOrders ?? 0;
  $paidOrders    = $paidOrders ?? 0;
  $todayRevenue  = $todayRevenue ?? 0;
  $totalRevenue  = $totalRevenue ?? 0;
  $recentOrders  = $recentOrders ?? collect();
  $lowStockItems = $lowStockItems ?? collect();
  
  // Weekly revenue data (last 7 days)
  $weeklyLabels = [];
  $weeklyData = [];
  for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i);
    $weeklyLabels[] = $date->format('d M');
    $weeklyData[] = \App\Models\Order::whereDate('created_at', $date)
      ->where('status', '!=', 'cancelled')
      ->sum('grand_total');
  }
  
  // Order status distribution
  $statusPending = \App\Models\Order::where('status', 'pending')->count();
  $statusPaid = \App\Models\Order::where('status', 'paid')->count();
  $statusProcessing = \App\Models\Order::where('status', 'processing')->count();
  $statusShipped = \App\Models\Order::where('status', 'shipped')->count();
  $statusCompleted = \App\Models\Order::where('status', 'completed')->count();
  $statusCancelled = \App\Models\Order::where('status', 'cancelled')->count();
  
  // Monthly comparison
  $thisMonthRevenue = \App\Models\Order::whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->where('status', '!=', 'cancelled')
    ->sum('grand_total');
  $lastMonthRevenue = \App\Models\Order::whereMonth('created_at', now()->subMonth()->month)
    ->whereYear('created_at', now()->subMonth()->year)
    ->where('status', '!=', 'cancelled')
    ->sum('grand_total');
  $growthPercent = $lastMonthRevenue > 0 ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;
  
  // Top products
  $topProducts = \DB::table('order_items')
    ->select('product_name', \DB::raw('SUM(qty) as total_sold'), \DB::raw('SUM(line_total) as revenue'))
    ->groupBy('product_name')
    ->orderByDesc('total_sold')
    ->limit(5)
    ->get();
  
  // Categories distribution
  $categoryStats = \App\Models\Product::select('category_id', \DB::raw('count(*) as count'))
    ->with('category')
    ->groupBy('category_id')
    ->get();
@endphp

<div class="space-y-8">

  {{-- Welcome Banner --}}
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#c9a962]/20 via-[#c9a962]/10 to-transparent p-8 border border-[#c9a962]/20 animate-entrance">
    <div class="absolute top-0 right-0 w-64 h-64 bg-[#c9a962]/10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
    <div class="relative z-10">
      <h2 class="text-2xl font-bold mb-2" style="color: var(--nadl-text)">Selamat Datang Kembali! 👋</h2>
      <p class="max-w-xl" style="color: var(--nadl-text-muted)">Berikut adalah ringkasan performa toko Anda hari ini. Pantau statistik penjualan dan kelola bisnis dengan lebih efektif.</p>
    </div>
    <div class="absolute bottom-4 right-8 flex items-center gap-3 text-sm">
      <span class="px-3 py-1.5 rounded-full bg-emerald-500/20 text-emerald-400 font-medium flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        Toko Aktif
      </span>
    </div>
  </div>

  {{-- Stat Cards Row 1 --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-entrance animate-entrance-delay-1">
    
    {{-- Total Revenue --}}
    <div class="group stat-card rounded-3xl p-6 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-[#c9a962]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
      <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center shadow-lg shadow-[#c9a962]/30">
            <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          @if($growthPercent != 0)
          <span class="flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full {{ $growthPercent > 0 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
            @if($growthPercent > 0)
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5-5 5 5H7z"/></svg>
            @else
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5H7z"/></svg>
            @endif
            {{ abs($growthPercent) }}%
          </span>
          @endif
        </div>
        <p class="text-sm font-medium text-green/50 mb-1">Total Pendapatan</p>
        <p class="text-2xl font-bold text-green">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <div class="mt-3 pt-3 border-t border-gren/10">
          <p class="text-xs text-[#c9a962] flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Hari ini: Rp {{ number_format($todayRevenue, 0, ',', '.') }}
          </p>
        </div>
      </div>
    </div>

    {{-- Total Orders --}}
    <div class="group stat-card rounded-3xl p-6 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
      <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
            <svg class="w-7 h-7 text-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-green/50 mb-1">Total Pesanan</p>
        <p class="text-3xl font-bold text-green">{{ $totalOrders }}</p>
        <div class="flex items-center gap-2 mt-3">
          <span class="text-xs px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-400 font-medium">{{ $pendingOrders }} pending</span>
          <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 font-medium">{{ $paidOrders }} lunas</span>
        </div>
      </div>
    </div>

    {{-- Total Products --}}
    <div class="group stat-card rounded-3xl p-6 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
      <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/30">
            <svg class="w-7 h-7 text-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
          </div>
        </div>
        <p class="text-sm font-medium text-green/50 mb-1">Total Produk</p>
        <p class="text-3xl font-bold text-green">{{ $totalProducts }}</p>
        <p class="text-xs text-green/40 mt-3">Produk aktif di katalog</p>
      </div>
    </div>

    {{-- Low Stock Alert --}}
    <div class="group stat-card rounded-3xl p-6 relative overflow-hidden {{ $lowStockCount > 0 ? 'border-amber-500/30' : '' }}">
      <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
      <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30 {{ $lowStockCount > 0 ? 'animate-pulse' : '' }}">
            <svg class="w-7 h-7 text-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
          </div>
          @if($lowStockCount > 0)
          <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-400 text-xs font-semibold animate-pulse">
            Perlu Restock!
          </span>
          @endif
        </div>
        <p class="text-sm font-medium text-green/50 mb-1">Stok Menipis</p>
        <p class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-amber-400' : 'text-green' }}">{{ $lowStockCount }}</p>
        <p class="text-xs text-green/40 mt-3">Produk dengan stok ≤ 5</p>
      </div>
    </div>

  </div>

  {{-- Charts Row --}}
  <div class="grid lg:grid-cols-3 gap-6">
    
    {{-- Revenue Chart --}}
    <div class="lg:col-span-2 glass-card rounded-3xl p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-green">Pendapatan Mingguan</h3>
          <p class="text-sm text-green/50">7 hari terakhir</p>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-full bg-gradient-to-r from-[#c9a962] to-[#e8d5a3]"></span>
          <span class="text-xs text-green/50">Total: Rp {{ number_format(array_sum($weeklyData), 0, ',', '.') }}</span>
        </div>
      </div>
      <div class="h-64">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>

    {{-- Order Status Chart --}}
    <div class="glass-card rounded-3xl p-6">
      <div class="mb-6">
        <h3 class="text-lg font-bold text-green">Status Pesanan</h3>
        <p class="text-sm text-green/50">Distribusi status</p>
      </div>
      <div class="h-48 flex items-center justify-center">
        <canvas id="statusChart"></canvas>
      </div>
      <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
          <span class="text-green/60">Pending ({{ $statusPending }})</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
          <span class="text-green/60">Lunas ({{ $statusPaid }})</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span>
          <span class="text-green/60">Proses ({{ $statusProcessing }})</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-purple-400"></span>
          <span class="text-green/60">Kirim ({{ $statusShipped }})</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-teal-400"></span>
          <span class="text-green/60">Selesai ({{ $statusCompleted }})</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
          <span class="text-green/60">Batal ({{ $statusCancelled }})</span>
        </div>
      </div>
    </div>

  </div>

  {{-- Top Products & Recent Orders --}}
  <div class="grid lg:grid-cols-3 gap-6">
    
    {{-- Top Selling Products --}}
    <div class="glass-card rounded-3xl p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-green">Produk Terlaris</h3>
          <p class="text-sm text-green/50">Berdasarkan penjualan</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-[#c9a962]/20 flex items-center justify-center">
          <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
          </svg>
        </div>
      </div>
      <div class="space-y-4">
        @forelse($topProducts as $index => $product)
          <div class="flex items-center gap-4 p-3 rounded-2xl bg-green/5 hover:bg-green/10 transition group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#c9a962]/30 to-[#c9a962]/10 flex items-center justify-center font-bold text-[#c9a962]">
              {{ $index + 1 }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-medium text-green truncate group-hover:text-[#c9a962] transition">{{ $product->product_name }}</p>
              <p class="text-xs text-green/40">{{ $product->total_sold }} terjual</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-semibold text-[#c9a962]">Rp {{ number_format($product->revenue, 0, ',', '.') }}</p>
            </div>
          </div>
        @empty
          <div class="py-8 text-center text-green/40">
            <svg class="w-10 h-10 mx-auto mb-3 text-green/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <span class="text-sm">Belum ada data penjualan</span>
          </div>
        @endforelse
      </div>
    </div>

    {{-- Recent Orders --}}
    <div class="lg:col-span-2 glass-card rounded-3xl p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-green">Pesanan Terbaru</h3>
          <p class="text-sm text-green/50">10 pesanan terakhir</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-[#c9a962] hover:text-[#e8d5a3] flex items-center gap-1 transition">
          Lihat Semua
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="text-left text-xs uppercase tracking-wider text-green/40 border-b border-green/10">
              <th class="pb-3 pr-4">Kode</th>
              <th class="pb-3 pr-4">Pelanggan</th>
              <th class="pb-3 pr-4">Total</th>
              <th class="pb-3 pr-4">Status</th>
              <th class="pb-3">Waktu</th>
            </tr>
          </thead>
          <tbody class="text-sm">
            @forelse($recentOrders as $order)
              <tr class="border-b border-green/5 hover:bg-green/5 transition">
                <td class="py-4 pr-4">
                  <span class="font-mono font-semibold text-[#c9a962]">{{ $order->code }}</span>
                </td>
                <td class="py-4 pr-4">
                  <div class="font-medium text-green">{{ $order->name }}</div>
                  <div class="text-xs text-green/40">{{ $order->email }}</div>
                </td>
                <td class="py-4 pr-4 font-semibold text-green">
                  Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                </td>
                <td class="py-4 pr-4">
                  @if($order->status === 'paid')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-400">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      Lunas
                    </span>
                  @elseif($order->status === 'pending')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-400">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                      Pending
                    </span>
                  @elseif($order->status === 'processing')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-400">
                      <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                      Diproses
                    </span>
                  @elseif($order->status === 'shipped')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-500/20 text-purple-400">
                      <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                      Dikirim
                    </span>
                  @elseif($order->status === 'completed')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-400">
                      <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
                      Selesai
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400">
                      {{ ucfirst($order->status) }}
                    </span>
                  @endif
                </td>
                <td class="py-4 text-xs text-green/40">
                  {{ $order->created_at->diffForHumans() }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-12 text-center text-green/40">
                  <div class="flex flex-col items-center gap-3">
                    <svg class="w-12 h-12 text-green/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>Belum ada pesanan</span>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- Low Stock & Quick Stats --}}
  <div class="grid lg:grid-cols-3 gap-6">
    
    {{-- Low Stock Items --}}
    <div class="lg:col-span-2 glass-card rounded-3xl p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-green">Stok Menipis</h3>
          <p class="text-sm text-green/50">Produk yang perlu di-restock</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-[#c9a962] hover:text-[#e8d5a3] transition">
          Kelola Produk
        </a>
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        @forelse($lowStockItems as $product)
          <div class="flex items-center gap-4 p-4 rounded-2xl bg-green/5 hover:bg-green/10 transition group">
            @if($product->image)
              <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                   class="w-14 h-14 rounded-xl object-cover">
            @else
              <div class="w-14 h-14 rounded-xl bg-[#c9a962]/10 flex items-center justify-center">
                <svg class="w-6 h-6 text-[#c9a962]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
            @endif
            <div class="flex-1 min-w-0">
              <p class="font-medium text-green truncate group-hover:text-[#c9a962] transition">{{ $product->name }}</p>
              <p class="text-xs text-green/40">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
            <div class="text-right">
              <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold 
                {{ $product->stock <= 2 ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400' }}">
                {{ $product->stock }} tersisa
              </span>
            </div>
          </div>
        @empty
          <div class="col-span-2 py-12 text-center text-green/40">
            <svg class="w-12 h-12 mx-auto mb-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-medium">Semua stok aman! 🎉</span>
            <p class="text-xs mt-1">Tidak ada produk dengan stok rendah</p>
          </div>
        @endforelse
      </div>
    </div>

    {{-- Quick Stats --}}
    <div class="glass-card rounded-3xl p-6">
      <div class="mb-6">
        <h3 class="text-lg font-bold text-geen">Statistik Cepat</h3>
        <p class="text-sm text-green/50">Bulan ini</p>
      </div>
      
      <div class="space-y-5">
        {{-- This Month Revenue --}}
        <div class="p-4 rounded-2xl bg-gradient-to-r from-[#c9a962]/20 to-transparent">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-green/50 mb-1">Pendapatan Bulan Ini</p>
              <p class="text-xl font-bold text-green">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#c9a962]/20 flex items-center justify-center">
              <svg class="w-6 h-6 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>

        {{-- Conversion Rate --}}
        <div class="p-4 rounded-2xl bg-green/5">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-green/50">Pesanan Lunas</span>
            <span class="text-sm font-bold text-emerald-400">
              {{ $totalOrders > 0 ? round(($paidOrders / $totalOrders) * 100) : 0 }}%
            </span>
          </div>
          <div class="h-2 bg-green/10 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all duration-500" 
                 style="width: {{ $totalOrders > 0 ? ($paidOrders / $totalOrders) * 100 : 0 }}%"></div>
          </div>
        </div>

        {{-- Processing Rate --}}
        <div class="p-4 rounded-2xl green/5">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-green/50">Dalam Proses</span>
            <span class="text-sm font-bold text-blue-400">
              {{ $totalOrders > 0 ? round((($statusProcessing + $statusShipped) / $totalOrders) * 100) : 0 }}%
            </span>
          </div>
          <div class="h-2 bg-green/10 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-blue-500 to-purple-400 rounded-full transition-all duration-500" 
                 style="width: {{ $totalOrders > 0 ? (($statusProcessing + $statusShipped) / $totalOrders) * 100 : 0 }}%"></div>
          </div>
        </div>

        {{-- Categories --}}
        <div class="p-4 rounded-2xl bg-green/5">
          <p class="text-xs text-green/50 mb-3">Kategori Produk</p>
          <div class="flex flex-wrap gap-2">
            @foreach($categoryStats as $stat)
              @if($stat->category)
                <span class="px-3 py-1.5 rounded-full bg-[#c9a962]/10 text-[#c9a962] text-xs font-medium">
                  {{ $stat->category->name }} ({{ $stat->count }})
                </span>
              @endif
            @endforeach
            @if($categoryStats->isEmpty())
              <span class="text-green/40 text-xs">Belum ada kategori</span>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>

</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Revenue Chart
  const revenueCtx = document.getElementById('revenueChart').getContext('2d');
  const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 250);
  revenueGradient.addColorStop(0, 'rgba(201, 169, 98, 0.5)');
  revenueGradient.addColorStop(1, 'rgba(201, 169, 98, 0)');
  
const weeklyLabels = {!! json_encode($weeklyLabels) !!};
const weeklyDataRaw = {!! json_encode($weeklyData) !!};
const weeklyData = (Array.isArray(weeklyDataRaw) ?
weeklyDataRaw : Object.values(weeklyDataRaw)).map(n => Number(String(n).replace(/[^\d]/g,'')) || 0);
  
console.log('weeklyLabels:', weeklyLabels);
console.log('weeklyData:', weeklyData);

  new Chart(revenueCtx, {
    type: 'line',
    data: {
      labels: weeklyLabels,
      datasets: [{
        label: 'Pendapatan',
        data: weeklyData,
        fill: true,
        backgroundColor: revenueGradient,
        borderColor: '#c9a962',
        borderWidth: 3,
        tension: 0.4,
        pointBackgroundColor: '#c9a962',
        pointBorderColor: '#0a0a0a',
        pointBorderWidth: 3,
        pointRadius: 6,
        pointHoverRadius: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(10, 10, 10, 0.9)',
          titleColor: '#c9a962',
          bodyColor: '#fff',
          borderColor: 'rgba(201, 169, 98, 0.3)',
          borderWidth: 1,
          padding: 12,
          cornerRadius: 12,
          callbacks: {
            label: function(context) {
              return 'Rp ' + context.raw.toLocaleString('id-ID');
            }
          }
        }
      },
      scales: {
        x: {
          grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
          ticks: { color: 'rgba(255, 255, 255, 0.4)', font: { size: 11 } }
        },
        y: {
          beginAtZero: true,
          grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
          ticks: { 
            color: 'rgba(255, 255, 255, 0.4)', 
            font: { size: 11 },
            callback: function(value) {
              if (value >= 1000000000) {
                return 'Rp ' + (value / 1000000000).toFixed(1).replace('.0', '') + ' M';
              } else if (value >= 1000000) {
                return 'Rp ' + (value / 1000000).toFixed(1).replace('.0', '') + ' Jt';
              } else if (value >= 1000) {
                return 'Rp ' + (value / 1000).toFixed(1).replace('.0', '') + ' Rb';
              }
              return 'Rp ' + value.toLocaleString('id-ID');
            }
          }
        }
      }
    }
  });

  // Status Chart (Doughnut)
  const statusCtx = document.getElementById('statusChart').getContext('2d');
  new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Lunas', 'Proses', 'Kirim', 'Selesai', 'Batal'],
      datasets: [{
        data: [{{ $statusPending }}, {{ $statusPaid }}, {{ $statusProcessing }}, {{ $statusShipped }}, {{ $statusCompleted }}, {{ $statusCancelled }}],
        backgroundColor: [
          'rgba(251, 191, 36, 0.8)',
          'rgba(52, 211, 153, 0.8)',
          'rgba(96, 165, 250, 0.8)',
          'rgba(168, 85, 247, 0.8)',
          'rgba(45, 212, 191, 0.8)',
          'rgba(248, 113, 113, 0.8)'
        ],
        borderColor: '#0a0a0a',
        borderWidth: 3,
        hoverOffset: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(10, 10, 10, 0.9)',
          titleColor: '#c9a962',
          bodyColor: '#fff',
          borderColor: 'rgba(201, 169, 98, 0.3)',
          borderWidth: 1,
          padding: 12,
          cornerRadius: 12
        }
      }
    }
  });
});
</script>
@endsection
