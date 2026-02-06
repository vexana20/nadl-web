@extends('admin.layouts.layout')
@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')
@section('page-subtitle', 'Total: ' . $total . ' produk')

@section('content')
<div class="space-y-6">

  {{-- Header Actions --}}
  <div class="flex items-center justify-between gap-4">
    <form method="GET" class="flex-1 max-w-lg">
      <div class="relative">
        <input type="text" name="q" value="{{ $q }}" 
               placeholder="Cari produk (nama / slug)..."
               class="w-full rounded-xl border border-[#c9a962]/20 bg-white/5 pl-12 pr-4 py-3 text-sm placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
               style="color: var(--nadl-text); background: var(--nadl-surface)">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>
    </form>
    
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 btn-primary rounded-xl px-5 py-3 text-sm font-semibold">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
      </svg>
      Tambah Produk
    </a>
  </div>

  {{-- Products Grid --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($products as $p)
      @php
        $stock = (int)($p->stock ?? 0);
        $low = $stock <= 5;
        $active = (bool)($p->is_active ?? true);
      @endphp

      <div class="stat-card rounded-3xl overflow-hidden group">
        {{-- Image --}}
        <div class="aspect-square bg-[#c9a962]/5 relative overflow-hidden">
          @if($p->image)
            <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
          @else
            <div class="absolute inset-0 flex items-center justify-center">
              <svg class="w-16 h-16 text-[#c9a962]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          @endif
          
          {{-- Status Badge --}}
          <div class="absolute top-3 left-3">
            @if(!$active)
              <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-black/80 text-white backdrop-blur">
                Nonaktif
              </span>
            @endif
          </div>

          {{-- Stock Badge --}}
          <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold backdrop-blur
              {{ $low ? 'bg-red-500 text-white' : 'bg-[#c9a962] text-black' }}">
              {{ $stock }} stok
            </span>
          </div>
        </div>

        {{-- Content --}}
        <div class="p-5">
          <h3 class="font-bold truncate mb-1" style="color: var(--nadl-text)">{{ $p->name }}</h3>
          <p class="text-xs mb-3" style="color: var(--nadl-text-dim)">{{ $p->slug }}</p>
          <p class="text-lg font-bold text-[#c9a962] mb-4">
            Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}
          </p>
          
          <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $p->id) }}"
               class="flex-1 rounded-xl py-2.5 text-center text-xs font-semibold border border-[#c9a962]/30 text-[#c9a962] hover:bg-[#c9a962]/10 transition">
              Edit
            </a>
            <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="flex-1"
                  onsubmit="return confirm('Yakin hapus produk ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="w-full rounded-xl py-2.5 text-xs font-semibold bg-red-500/10 text-red-400 hover:bg-red-500/20 transition">
                Hapus
              </button>
            </form>
          </div>
        </div>
      </div>

    @empty
      <div class="col-span-full">
        <div class="glass-card rounded-3xl p-16 text-center">
          <div class="w-20 h-20 rounded-full bg-[#c9a962]/10 mx-auto mb-6 flex items-center justify-center">
            <svg class="w-10 h-10 text-[#c9a962]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold mb-2" style="color: var(--nadl-text)">Tidak ada produk</h3>
          <p class="mb-6" style="color: var(--nadl-text-muted)">
            @if($q)
              Tidak ditemukan produk untuk "{{ $q }}"
            @else
              Mulai tambahkan produk pertama Anda
            @endif
          </p>
          @if($q)
            <a href="{{ route('admin.products.index') }}" class="text-[#c9a962] font-semibold hover:underline">
              Reset pencarian
            </a>
          @else
            <a href="{{ route('admin.products.create') }}" class="btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Tambah Produk
            </a>
          @endif
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($products->hasPages())
    <div class="glass-card rounded-2xl p-4">
      {{ $products->links() }}
    </div>
  @endif

</div>
@endsection
