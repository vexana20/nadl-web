@php
    $isEdit = isset($category);
@endphp

<div class="glass-card rounded-3xl p-5 md:p-6 space-y-6">

    @if ($errors->any())
        <div class="rounded-2xl p-4 text-sm font-semibold bg-red-500/10 border border-red-500/20 text-red-400">
            <div class="mb-2">Ada input yang belum benar:</div>
            <ul class="list-disc ml-5 font-medium">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-5">
        <!-- Nama -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Nama Kategori</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $isEdit ? $category->name : '') }}"
                placeholder="Contoh: Croptops"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
                required
            />
            <p class="text-xs text-white/40">Nama akan dipakai untuk slug otomatis.</p>
        </div>

        <!-- Slug -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Slug</label>
            <input
                id="slug"
                name="slug"
                type="text"
                value="{{ old('slug', $isEdit ? $category->slug : '') }}"
                placeholder="contoh: croptops"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
            <p class="text-xs text-white/40">
                Boleh kosong, nanti otomatis dibuat dari nama.
            </p>
        </div>

        <!-- Status -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Status</label>
            <label class="flex items-center gap-3 rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 cursor-pointer hover:bg-white/10 transition">
                <input
                    name="is_active"
                    type="checkbox"
                    value="1"
                    @checked(old('is_active', $isEdit ? (bool)($category->is_active ?? true) : true))
                    class="h-4 w-4 rounded border-[#c9a962]/30 bg-white/10 text-[#c9a962] focus:ring-[#c9a962]/30"
                />
                <span class="text-sm font-semibold text-white">Aktifkan kategori</span>
            </label>
        </div>

        <!-- Deskripsi (full width) -->
        <div class="md:col-span-2 space-y-2">
            <label class="text-sm font-semibold text-white">Deskripsi (Opsional)</label>
            <textarea
                name="description"
                rows="3"
                placeholder="Tulis deskripsi kategori..."
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            >{{ old('description', $isEdit ? ($category->description ?? '') : '') }}</textarea>
        </div>

        <!-- Gambar Kategori (full width) -->
        <div class="md:col-span-2 space-y-2">
            <label class="text-sm font-semibold text-white">Gambar Kategori (Opsional)</label>
            
            <!-- Current Image Preview (for edit mode) -->
            @if($isEdit && $category->image)
                <div class="mb-3 p-4 rounded-2xl border border-[#c9a962]/20 bg-white/5">
                    <p class="text-xs font-medium mb-2 text-white/50">Gambar saat ini:</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/'.$category->image) }}" 
                             alt="{{ $category->name }}"
                             class="w-24 h-16 object-cover rounded-xl border border-[#c9a962]/20">
                        <div class="text-sm text-white/50">
                            {{ basename($category->image) }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Upload Area -->
            <div class="relative">
                <input
                    type="file"
                    name="image"
                    id="catImageInput"
                    accept="image/*"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                    onchange="previewCatImage(this)"
                />
                <div id="catUploadArea" 
                     class="w-full rounded-2xl px-4 py-6 border-2 border-dashed border-[#c9a962]/20 bg-white/5 text-center transition hover:border-[#c9a962]/50 hover:bg-[#c9a962]/5">
                    <div id="catUploadPlaceholder">
                        <svg class="w-8 h-8 mx-auto mb-2 text-[#c9a962]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-sm font-semibold text-white">Klik untuk upload gambar</p>
                        <p class="text-xs mt-1 text-white/40">JPG, PNG, WebP - max 2MB</p>
                    </div>
                    <div id="catImagePreview" class="hidden">
                        <img id="catPreviewImg" src="" alt="Preview" class="max-h-32 mx-auto rounded-xl">
                        <p id="catPreviewName" class="text-sm font-medium mt-2 text-white"></p>
                        <button type="button" onclick="clearCatImage()" class="text-xs mt-2 px-3 py-1 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 transition">
                            Hapus Gambar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse md:flex-row md:items-center md:justify-between gap-3">
        <a href="{{ route('admin.categories.index') }}"
           class="rounded-2xl px-5 py-3 text-sm font-semibold border border-[#c9a962]/20 text-white/70 hover:text-white hover:bg-white/5 transition text-center">
            ← Kembali
        </a>

        <button type="submit"
                class="btn-primary rounded-2xl px-6 py-3 text-sm font-extrabold hover:opacity-95 transition">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
        </button>
    </div>
</div>

<script>
(function () {
  const name = document.getElementById('name');
  const slug = document.getElementById('slug');
  if (!name || !slug) return;

  function slugify(text){
    return text
      .toString()
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  }

  name.addEventListener('input', () => {
    if (slug.value.trim() === '') {
      slug.value = slugify(name.value);
    }
  });
})();

// Image preview functions for category
function previewCatImage(input) {
  const placeholder = document.getElementById('catUploadPlaceholder');
  const preview = document.getElementById('catImagePreview');
  const previewImg = document.getElementById('catPreviewImg');
  const previewName = document.getElementById('catPreviewName');
  
  if (input.files && input.files[0]) {
    const file = input.files[0];
    const reader = new FileReader();
    
    reader.onload = function(e) {
      previewImg.src = e.target.result;
      previewName.textContent = file.name;
      placeholder.classList.add('hidden');
      preview.classList.remove('hidden');
    };
    
    reader.readAsDataURL(file);
  }
}

function clearCatImage() {
  const input = document.getElementById('catImageInput');
  const placeholder = document.getElementById('catUploadPlaceholder');
  const preview = document.getElementById('catImagePreview');
  const previewImg = document.getElementById('catPreviewImg');
  
  input.value = '';
  previewImg.src = '';
  preview.classList.add('hidden');
  placeholder.classList.remove('hidden');
}
</script>
