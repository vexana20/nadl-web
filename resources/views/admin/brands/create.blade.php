@extends('admin.layouts.layout')
@section('title', 'Tambah Brand')
@section('page-title', 'Tambah Brand')
@section('page-subtitle', 'Buat brand baru dengan filosofi dan visi misi')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="glass-card rounded-2xl p-6 space-y-6">
            <h3 class="font-bold text-lg border-b pb-4" style="color: var(--nadl-text); border-color: var(--nadl-border)">Informasi Brand</h3>
            
            <!-- Name & Slug -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Nama Brand <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                    @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Slug (opsional)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generate jika kosong"
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                    @error('slug') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <!-- Logo -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Logo Brand</label>
                <div class="flex items-center gap-4">
                    <div class="w-24 h-24 rounded-xl border-2 border-dashed flex items-center justify-center overflow-hidden"
                         style="border-color: var(--nadl-border)">
                        <img id="logo-preview" src="" alt="" class="w-full h-full object-cover hidden">
                        <svg class="w-8 h-8 logo-placeholder" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" onchange="previewLogo(this)">
                    <button type="button" onclick="document.getElementById('logo-input').click()" 
                            class="px-4 py-2 rounded-lg border transition hover:border-[#c9a962] hover:text-[#c9a962]"
                            style="border-color: var(--nadl-border); color: var(--nadl-text)">
                        Pilih Gambar
                    </button>
                </div>
                @error('logo') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('description') }}</textarea>
            </div>
            
            <!-- Active Status -->
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                       class="w-5 h-5 rounded border-gray-300 text-[#c9a962] focus:ring-[#c9a962]">
                <label for="is_active" class="text-sm font-medium" style="color: var(--nadl-text)">Brand Aktif</label>
            </div>
        </div>
        
        <!-- Philosophy Section -->
        <div class="glass-card rounded-2xl p-6 space-y-6">
            <h3 class="font-bold text-lg border-b pb-4" style="color: var(--nadl-text); border-color: var(--nadl-border)">Filosofi & Identitas</h3>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                        Filosofi
                    </span>
                </label>
                <textarea name="philosophy" rows="4" placeholder="Ceritakan filosofi di balik brand ini..."
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('philosophy') }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Visi
                    </span>
                </label>
                <textarea name="vision" rows="3" placeholder="Visi brand untuk masa depan..."
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('vision') }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        Misi
                    </span>
                </label>
                <textarea name="mission" rows="4" placeholder="Misi-misi yang dijalankan oleh brand..."
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('mission') }}</textarea>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-semibold">
                Simpan Brand
            </button>
            <a href="{{ route('admin.brands.index') }}" class="px-6 py-3 rounded-xl border transition hover:border-[#c9a962]"
               style="border-color: var(--nadl-border); color: var(--nadl-text)">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('logo-preview').src = e.target.result;
            document.getElementById('logo-preview').classList.remove('hidden');
            document.querySelector('.logo-placeholder').classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
