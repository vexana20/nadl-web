@extends('admin.layouts.layout')
@section('title', 'Edit Brand')
@section('page-title', 'Edit Brand')
@section('page-subtitle', 'Ubah informasi brand')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        
        <div class="glass-card rounded-2xl p-6 space-y-6">
            <h3 class="font-bold text-lg border-b pb-4" style="color: var(--nadl-text); border-color: var(--nadl-border)">Informasi Brand</h3>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Nama Brand <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $brand->name) }}" required
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}"
                           class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                           style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Logo Brand</label>
                <div class="flex items-center gap-4">
                    <div class="w-24 h-24 rounded-xl border-2 border-dashed flex items-center justify-center overflow-hidden"
                         style="border-color: var(--nadl-border)">
                        @if($brand->logo)
                        <img id="logo-preview" src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-full h-full object-cover">
                        @else
                        <img id="logo-preview" src="" alt="" class="w-full h-full object-cover hidden">
                        <svg class="w-8 h-8 logo-placeholder" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        @endif
                    </div>
                    <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" onchange="previewLogo(this)">
                    <button type="button" onclick="document.getElementById('logo-input').click()" 
                            class="px-4 py-2 rounded-lg border transition hover:border-[#c9a962] hover:text-[#c9a962]"
                            style="border-color: var(--nadl-border); color: var(--nadl-text)">
                        Ganti Gambar
                    </button>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('description', $brand->description) }}</textarea>
            </div>
            
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $brand->is_active ? 'checked' : '' }}
                       class="w-5 h-5 rounded border-gray-300 text-[#c9a962] focus:ring-[#c9a962]">
                <label for="is_active" class="text-sm font-medium" style="color: var(--nadl-text)">Brand Aktif</label>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 space-y-6">
            <h3 class="font-bold text-lg border-b pb-4" style="color: var(--nadl-text); border-color: var(--nadl-border)">Filosofi & Identitas</h3>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Filosofi</label>
                <textarea name="philosophy" rows="4"
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('philosophy', $brand->philosophy) }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Visi</label>
                <textarea name="vision" rows="3"
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('vision', $brand->vision) }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Misi</label>
                <textarea name="mission" rows="4"
                          class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                          style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">{{ old('mission', $brand->mission) }}</textarea>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-semibold">Simpan Perubahan</button>
            <a href="{{ route('admin.brands.index') }}" class="px-6 py-3 rounded-xl border transition"
               style="border-color: var(--nadl-border); color: var(--nadl-text)">Batal</a>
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
            const placeholder = document.querySelector('.logo-placeholder');
            if (placeholder) placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
