@extends('admin.layouts.layout')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Kelola pengaturan toko dan hero slides')

@section('content')
<div class="space-y-8">
    
    <!-- Hero Slides -->
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-lg" style="color: var(--nadl-text)">Hero Slides</h3>
                <p class="text-sm" style="color: var(--nadl-text-dim)">Gambar slider di halaman utama store</p>
            </div>
        </div>
        
        <!-- Current Slides -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            @forelse($heroSlides as $index => $slide)
            <div class="relative group rounded-xl overflow-hidden aspect-video">
                @if(!empty($slide['image']))
                    @if(str_starts_with($slide['image'], '/images/'))
                    <img src="{{ asset($slide['image']) }}" alt="Slide {{ $index + 1 }}" class="w-full h-full object-cover">
                    @else
                    <img src="{{ asset('storage/' . $slide['image']) }}" alt="Slide {{ $index + 1 }}" class="w-full h-full object-cover">
                    @endif
                @else
                <div class="w-full h-full bg-gradient-to-br from-[#c9a962]/20 to-[#c9a962]/5 flex items-center justify-center">
                    <span style="color: var(--nadl-text-dim)">No Image</span>
                </div>
                @endif
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-4">
                    <div class="flex-1">
                        <p class="font-bold text-white">{{ $slide['title'] ?? 'Slide ' . ($index + 1) }}</p>
                        <p class="text-xs text-white/60">{{ $slide['subtitle'] ?? '' }}</p>
                    </div>
                    <form action="{{ route('admin.settings.hero-slides.delete') }}" method="POST">
                        @csrf @method('DELETE')
                        <input type="hidden" name="index" value="{{ $index }}">
                        <button type="submit" onclick="return confirm('Hapus slide ini?')" 
                                class="p-2 rounded-lg bg-red-500/80 text-white hover:bg-red-500 transition opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center rounded-xl border-2 border-dashed" style="border-color: var(--nadl-border)">
                <svg class="w-12 h-12 mx-auto mb-3" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p style="color: var(--nadl-text-dim)">Belum ada slide</p>
            </div>
            @endforelse
        </div>
        
        <!-- Add New Slide -->
        <form action="{{ route('admin.settings.hero-slides.add') }}" method="POST" enctype="multipart/form-data" class="border-t pt-6" style="border-color: var(--nadl-border)">
            @csrf
            <h4 class="font-semibold mb-4" style="color: var(--nadl-text)">Tambah Slide Baru</h4>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Gambar <span class="text-red-400">*</span></label>
                    <input type="file" name="image" accept="image/*" required
                           class="w-full px-4 py-3 rounded-xl border transition"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Judul</label>
                    <input type="text" name="title" placeholder="OWN THE SCENE"
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Subtitle</label>
                    <input type="text" name="subtitle" placeholder="New Collection 2026"
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                </div>
            </div>
            <button type="submit" class="btn-primary px-6 py-3 rounded-xl mt-4">
                Tambah Slide
            </button>
        </form>
    </div>
    
</div>
@endsection
