@extends('admin.layouts.layout')
@section('title', 'Brand Management')
@section('page-title', 'Brand Management')
@section('page-subtitle', 'Kelola brand dan filosofi perusahaan')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[#c9a962] font-medium text-sm">{{ $brands->total() }} brand terdaftar</span>
        </div>
        <a href="{{ route('admin.brands.create') }}" class="btn-primary inline-flex items-center gap-2 px-5 py-3 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Brand
        </a>
    </div>

    <!-- Brands Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($brands as $brand)
        <div class="glass-card rounded-2xl overflow-hidden group">
            <!-- Logo -->
            <div class="aspect-video bg-gradient-to-br from-[#c9a962]/20 to-[#c9a962]/5 flex items-center justify-center relative overflow-hidden">
                @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-full h-full object-cover">
                @else
                <div class="text-4xl font-black text-[#c9a962]/50">{{ strtoupper(substr($brand->name, 0, 2)) }}</div>
                @endif
                
                <!-- Actions Overlay -->
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                    <a href="{{ route('admin.brands.edit', $brand) }}" class="p-3 rounded-xl bg-white/20 hover:bg-[#c9a962] hover:text-black transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </a>
                    <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Hapus brand ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-3 rounded-xl bg-white/20 hover:bg-red-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Info -->
            <div class="p-5">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-lg" style="color: var(--nadl-text)">{{ $brand->name }}</h3>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $brand->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                        {{ $brand->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                
                @if($brand->description)
                <p class="text-sm mb-3 line-clamp-2" style="color: var(--nadl-text-muted)">{{ $brand->description }}</p>
                @endif
                
                <div class="flex items-center gap-4 text-xs" style="color: var(--nadl-text-dim)">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        {{ $brand->products_count }} produk
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center" style="color: var(--nadl-text-dim)">
            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="font-bold text-lg mb-2" style="color: var(--nadl-text)">Belum ada brand</h3>
            <p class="text-sm">Tambahkan brand pertama untuk memulai</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($brands->hasPages())
    <div class="flex justify-center">
        {{ $brands->links() }}
    </div>
    @endif
    
</div>
@endsection
