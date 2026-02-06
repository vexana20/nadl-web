@extends('admin.layouts.layout')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('page-subtitle', 'Total: ' . $total . ' kategori')

@section('content')
<div class="space-y-6">

  {{-- Header Actions --}}
  <div class="flex items-center justify-between gap-4">
    <form method="GET" class="flex-1 max-w-lg">
      <div class="relative">
        <input type="text" name="q" value="{{ $q }}" 
               placeholder="Cari kategori (nama / slug)..."
               class="w-full rounded-xl border border-[#c9a962]/20 bg-white/5 pl-12 pr-4 py-3 text-sm text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>
    </form>
    
    <a href="{{ route('admin.categories.create') }}"
       class="inline-flex items-center gap-2 btn-primary rounded-xl px-5 py-3 text-sm font-semibold">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
      </svg>
      Tambah Kategori
    </a>
  </div>

  {{-- Categories Grid --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($categories as $cat)
      @php
        $active = (bool)($cat->is_active ?? true);
      @endphp

      <div class="stat-card rounded-3xl overflow-hidden group">
        {{-- Image --}}
        <div class="aspect-video bg-[#c9a962]/5 relative overflow-hidden">
          @if($cat->image)
            <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
          @else
            <div class="absolute inset-0 flex items-center justify-center">
              <svg class="w-12 h-12 text-[#c9a962]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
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

          {{-- Products Count Badge --}}
          <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#c9a962] text-black backdrop-blur">
              {{ $cat->products_count }} produk
            </span>
          </div>
        </div>

        {{-- Content --}}
        <div class="p-5">
          <h3 class="font-bold text-white truncate mb-1">{{ $cat->name }}</h3>
          <p class="text-xs text-white/40 mb-4">{{ $cat->slug }}</p>
          
          <div class="flex gap-2">
            <a href="{{ route('admin.categories.edit', $cat->id) }}"
               class="flex-1 rounded-xl py-2.5 text-center text-xs font-semibold border border-[#c9a962]/30 text-[#c9a962] hover:bg-[#c9a962]/10 transition">
              Edit
            </a>
            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="flex-1"
                  onsubmit="return confirm('Yakin hapus kategori ini? Produk di kategori ini tetap ada.')">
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
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-white mb-2">Tidak ada kategori</h3>
          <p class="text-white/50 mb-6">
            @if($q)
              Tidak ditemukan kategori untuk "{{ $q }}"
            @else
              Mulai tambahkan kategori pertama Anda
            @endif
          </p>
          @if($q)
            <a href="{{ route('admin.categories.index') }}" class="text-[#c9a962] font-semibold hover:underline">
              Reset pencarian
            </a>
          @else
            <a href="{{ route('admin.categories.create') }}" class="btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Tambah Kategori
            </a>
          @endif
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($categories->hasPages())
    <div class="glass-card rounded-2xl p-4">
      {{ $categories->links() }}
    </div>
  @endif

</div>
@endsection
