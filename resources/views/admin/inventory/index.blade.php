@extends('admin.layouts.layout')
@section('title', 'Inventori')
@section('page-title', 'Inventori')
@section('page-subtitle', 'Kelola stok produk')

@section('content')
<div class="space-y-6">
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="glass-card rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: var(--nadl-text-dim)">Total Produk</p>
                    <p class="text-2xl font-bold" style="color: var(--nadl-text)">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#c9a962]/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: var(--nadl-text-dim)">Stok Menipis</p>
                    <p class="text-2xl font-bold text-amber-400">{{ $stats['low_stock'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: var(--nadl-text-dim)">Habis</p>
                    <p class="text-2xl font-bold text-red-400">{{ $stats['out_of_stock'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="flex-1 px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                   style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
            
            <select name="stock_status" onchange="this.form.submit()"
                    class="px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50"
                    style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                <option value="">Semua Status</option>
                <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia (>5)</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Menipis (≤5)</option>
                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Habis</option>
            </select>
            
            <button type="submit" class="btn-primary px-6 py-3 rounded-xl">Cari</button>
        </form>
    </div>

    <!-- Products Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b" style="border-color: var(--nadl-border)">
                        <th class="text-left px-6 py-4 text-sm font-semibold" style="color: var(--nadl-text)">Produk</th>
                        <th class="text-left px-6 py-4 text-sm font-semibold" style="color: var(--nadl-text)">Kategori</th>
                        <th class="text-center px-6 py-4 text-sm font-semibold" style="color: var(--nadl-text)">Stok</th>
                        <th class="text-center px-6 py-4 text-sm font-semibold" style="color: var(--nadl-text)">Status</th>
                        <th class="text-center px-6 py-4 text-sm font-semibold" style="color: var(--nadl-text)">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="border-b hover:bg-white/5 transition" style="border-color: var(--nadl-border)">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover">
                                @else
                                <div class="w-12 h-12 rounded-xl bg-[#c9a962]/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#c9a962]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                @endif
                                <div>
                                    <p class="font-medium" style="color: var(--nadl-text)">{{ $product->name }}</p>
                                    <p class="text-sm" style="color: var(--nadl-text-dim)">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm" style="color: var(--nadl-text-muted)">
                            {{ $product->category->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.inventory.update', $product) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                       class="w-20 text-center px-3 py-2 rounded-lg border transition focus:ring-2 focus:ring-[#c9a962]/50"
                                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                                <button type="submit" class="p-2 rounded-lg bg-[#c9a962]/20 text-[#c9a962] hover:bg-[#c9a962] hover:text-black transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->stock == 0)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400">Habis</span>
                            @elseif($product->stock <= 5)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-400">Menipis</span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-400">Tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-2 rounded-lg hover:bg-[#c9a962]/10 text-[#c9a962] transition inline-block">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center" style="color: var(--nadl-text-dim)">
                            Tidak ada produk ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
    <div class="flex justify-center">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
