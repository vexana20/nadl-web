@php
    $isEdit = isset($product);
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
            <label class="text-sm font-semibold text-white">Nama Produk</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $isEdit ? $product->name : '') }}"
                placeholder="Contoh: Baby Tee NADL"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
                required
            />
            <p class="text-xs text-white/40">Nama akan dipakai untuk slug otomatis.</p>
        </div>

        <!-- Slug -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Slug (URL)</label>
            <input
                id="slug"
                name="slug"
                type="text"
                value="{{ old('slug', $isEdit ? $product->slug : '') }}"
                placeholder="contoh: baby-tee-nadl"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
            <p class="text-xs text-white/40">
                Boleh kosong, nanti otomatis dibuat dari nama.
            </p>
        </div>

        <!-- Kategori -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Kategori</label>
            <select
                name="category_id"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            >
                <option value="" class="bg-[#1a1a1a]">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" class="bg-[#1a1a1a]"
                        @selected(old('category_id', $isEdit ? $product->category_id : '') == $cat->id)
                    >{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Brand -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Brand</label>
            <select
                name="brand_id"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            >
                <option value="" class="bg-[#1a1a1a]">-- Pilih Brand --</option>
                @foreach($brands ?? [] as $brand)
                    <option value="{{ $brand->id }}" class="bg-[#1a1a1a]"
                        @selected(old('brand_id', $isEdit ? $product->brand_id : '') == $brand->id)
                    >{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Harga -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Harga (Rp)</label>
            <input
                name="price"
                type="number"
                min="0"
                value="{{ old('price', $isEdit ? $product->price : '') }}"
                placeholder="299999"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
                required
            />
        </div>

        <!-- Compare at price -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Harga Coret (Opsional)</label>
            <input
                name="compare_at_price"
                type="number"
                min="0"
                value="{{ old('compare_at_price', $isEdit ? ($product->compare_at_price ?? '') : '') }}"
                placeholder="350000"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
        </div>

        <!-- Stock -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Stock</label>
            <input
                name="stock"
                type="number"
                min="0"
                value="{{ old('stock', $isEdit ? ($product->stock ?? 0) : 0) }}"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
            <p class="text-xs text-white/40">Kalau kosong akan dianggap 0.</p>
        </div>

        <!-- Status -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Status</label>
            <label class="flex items-center gap-3 rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 cursor-pointer hover:bg-white/10 transition">
                <input
                    name="is_active"
                    type="checkbox"
                    value="1"
                    @checked(old('is_active', $isEdit ? (bool)($product->is_active ?? true) : true))
                    class="h-4 w-4 rounded border-[#c9a962]/30 bg-white/10 text-[#c9a962] focus:ring-[#c9a962]/30"
                />
                <span class="text-sm font-semibold text-white">Aktifkan produk</span>
            </label>
        </div>

        <!-- Available Sizes -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Ukuran (Size)</label>
            <input
                name="available_sizes"
                type="text"
                value="{{ old('available_sizes', $isEdit && $product->available_sizes ? implode(', ', $product->available_sizes) : '') }}"
                placeholder="S, M, L, XL, XXL"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
            <p class="text-xs text-white/40">Pisahkan dengan koma. Contoh: S, M, L, XL</p>
        </div>

        <!-- Available Colors -->
        <div class="space-y-2">
            <label class="text-sm font-semibold text-white">Warna (Color)</label>
            <input
                name="available_colors"
                type="text"
                value="{{ old('available_colors', $isEdit && $product->available_colors ? implode(', ', $product->available_colors) : '') }}"
                placeholder="#000000, #ffffff, #c9a962"
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            />
            <p class="text-xs text-white/40">Pisahkan dengan koma. Gunakan hex code. Contoh: #000000, #ffffff</p>
        </div>

        <!-- Deskripsi (full width) -->
        <div class="md:col-span-2 space-y-2">
            <label class="text-sm font-semibold text-white">Deskripsi (Opsional)</label>
            <textarea
                name="description"
                rows="5"
                placeholder="Tulis deskripsi produk..."
                class="w-full rounded-2xl px-4 py-3 border border-[#c9a962]/20 bg-white/5 text-white placeholder-white/40 outline-none focus:ring-2 focus:ring-[#c9a962]/30 focus:border-[#c9a962]/50 transition"
            >{{ old('description', $isEdit ? ($product->description ?? '') : '') }}</textarea>
        </div>

        <!-- Gambar Utama -->
        <div class="md:col-span-2 space-y-2">
            <label class="text-sm font-semibold text-white">Gambar Utama</label>
            
            <!-- Current Image Preview (for edit mode) -->
            @if($isEdit && $product->image)
                <div class="mb-3 p-4 rounded-2xl border border-[#c9a962]/20 bg-white/5">
                    <p class="text-xs font-medium mb-2 text-white/50">Gambar saat ini:</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/'.$product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-24 h-24 object-cover rounded-xl border border-[#c9a962]/20">
                        <div class="text-sm text-white/50">
                            {{ basename($product->image) }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Upload Area -->
            <div class="relative">
                <input
                    type="file"
                    name="image"
                    id="imageInput"
                    accept="image/*"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                    onchange="previewImage(this)"
                />
                <div id="uploadArea" 
                     class="w-full rounded-2xl px-4 py-8 border-2 border-dashed border-[#c9a962]/20 bg-white/5 text-center transition hover:border-[#c9a962]/50 hover:bg-[#c9a962]/5">
                    <div id="uploadPlaceholder">
                        <svg class="w-10 h-10 mx-auto mb-3 text-[#c9a962]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-sm font-semibold text-white">Klik untuk upload gambar utama</p>
                        <p class="text-xs mt-1 text-white/40">JPG, PNG, WebP max 2MB</p>
                    </div>
                    <div id="imagePreview" class="hidden">
                        <img id="previewImg" src="" alt="Preview" class="max-h-40 mx-auto rounded-xl">
                        <p id="previewName" class="text-sm font-medium mt-2 text-white"></p>
                        <button type="button" onclick="clearImage()" class="text-xs mt-2 px-3 py-1 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 transition">
                            Hapus Gambar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery Images/Videos -->
        <div class="md:col-span-2 space-y-2">
            <label class="text-sm font-semibold text-white">Galeri (Opsional) - Maks 10 File</label>
            <p class="text-xs text-white/40 mb-3">Upload gambar atau video tambahan untuk produk ini.</p>
            
            <!-- Existing Gallery (for edit mode) -->
            @if($isEdit && $product->images && $product->images->count() > 0)
                <div class="mb-4">
                    <p class="text-xs font-medium mb-3 text-white/50">Galeri saat ini:</p>
                    <div class="grid grid-cols-3 md:grid-cols-5 gap-3">
                        @foreach($product->images as $img)
                            <div class="relative group aspect-square rounded-xl overflow-hidden border border-[#c9a962]/20">
                                @if($img->type === 'video')
                                    <video src="{{ asset('storage/'.$img->path) }}" class="w-full h-full object-cover"></video>
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </div>
                                @else
                                    <img src="{{ asset('storage/'.$img->path) }}" class="w-full h-full object-cover">
                                @endif
                                <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer">
                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="mr-2">
                                    <span class="text-xs text-white">Hapus</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Gallery Upload -->
            <div class="relative">
                <input
                    type="file"
                    name="gallery[]"
                    id="galleryInput"
                    accept="image/*,video/*"
                    multiple
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                    onchange="previewGallery(this)"
                />
                <div class="w-full rounded-2xl px-4 py-6 border-2 border-dashed border-[#c9a962]/20 bg-white/5 text-center transition hover:border-[#c9a962]/50 hover:bg-[#c9a962]/5">
                    <svg class="w-8 h-8 mx-auto mb-2 text-[#c9a962]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <p class="text-sm font-semibold text-white">Tambah Gambar/Video Galeri</p>
                    <p class="text-xs mt-1 text-white/40">JPG, PNG, WebP, MP4, WebM max 10MB per file</p>
                </div>
            </div>
            <div id="galleryPreview" class="grid grid-cols-3 md:grid-cols-5 gap-3 mt-3"></div>
        </div>
    </div>

    <div class="flex flex-col-reverse md:flex-row md:items-center md:justify-between gap-3 pt-4 border-t border-[#c9a962]/10">
        <a href="{{ route('admin.products.index') }}"
           class="rounded-2xl px-5 py-3 text-sm font-semibold border border-[#c9a962]/20 text-white/70 hover:text-white hover:bg-white/5 transition text-center">
            ← Kembali
        </a>

        <button type="submit"
                class="btn-primary rounded-2xl px-6 py-3 text-sm font-extrabold hover:opacity-95 transition">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}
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

// Image preview functions
function previewImage(input) {
  const placeholder = document.getElementById('uploadPlaceholder');
  const preview = document.getElementById('imagePreview');
  const previewImg = document.getElementById('previewImg');
  const previewName = document.getElementById('previewName');
  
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

function clearImage() {
  const input = document.getElementById('imageInput');
  const placeholder = document.getElementById('uploadPlaceholder');
  const preview = document.getElementById('imagePreview');
  const previewImg = document.getElementById('previewImg');
  
  input.value = '';
  previewImg.src = '';
  preview.classList.add('hidden');
  placeholder.classList.remove('hidden');
}

function previewGallery(input) {
  const previewContainer = document.getElementById('galleryPreview');
  
  if (input.files) {
    Array.from(input.files).forEach((file, index) => {
      const reader = new FileReader();
      const div = document.createElement('div');
      div.className = 'relative aspect-square rounded-xl overflow-hidden border border-[#c9a962]/20 bg-white/5';
      
      reader.onload = function(e) {
        if (file.type.startsWith('video')) {
          div.innerHTML = `
            <video src="${e.target.result}" class="w-full h-full object-cover"></video>
            <div class="absolute inset-0 flex items-center justify-center bg-black/30">
              <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
          `;
        } else {
          div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        previewContainer.appendChild(div);
      };
      
      reader.readAsDataURL(file);
    });
  }
}
</script>
