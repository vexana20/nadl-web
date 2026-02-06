@extends('layouts.store', ['title' => $product->name . ' - NADL'])

@section('content')
  <div class="grid lg:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-black/10 overflow-hidden">
      <div class="aspect-[4/3] bg-[#EFE7DD] flex items-center justify-center">
        <span class="opacity-50 text-sm">No Image</span>
      </div>
    </div>

    <div>
      <a href="/" class="text-sm opacity-70 hover:underline">← Kembali ke Shop</a>

      <h1 class="mt-3 text-3xl font-semibold">{{ $product->name }}</h1>
      <p class="mt-2 text-xl font-semibold">
        Rp {{ number_format($product->price, 0, ',', '.') }}
      </p>

      <div class="mt-4 p-4 rounded-2xl bg-white border border-black/10">
        <p class="text-sm opacity-70">Stok: <b class="text-[#2B1B12]">{{ $product->stock ?? 0 }}</b></p>
        <p class="mt-3 text-sm leading-relaxed opacity-80">
          {{ $product->description ?: 'Deskripsi belum diisi.' }}
        </p>
      </div>

      <div class="mt-5 flex gap-3">
        <form method="POST" action="{{ route('cart.add', $product) }}" class="flex-1">
          @csrf
          <button class="w-full px-5 py-3 rounded-2xl bg-[#2B1B12] text-[#F7F2EA] hover:opacity-90">
            Tambah ke Keranjang
          </button>
        </form>
        <a href="/cart" class="px-5 py-3 rounded-2xl border border-black/10 hover:bg-black/5">
          Lihat Cart
        </a>
      </div>
    </div>
  </div>
@endsection
