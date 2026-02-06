@extends('layouts.store', ['title' => 'Pesanan Berhasil - NADL'])

@section('content')
<div class="max-w-2xl mx-auto text-center">
  <div class="rounded-3xl border border-black/10 bg-white p-10">
    <!-- Success Icon -->
    <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-6">
      <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
      </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-green-600 mb-2">Pesanan Berhasil!</h1>
    <p class="text-lg opacity-70 mb-6">Terima kasih telah berbelanja di NADL</p>

    <div class="bg-[#F7F2EA] rounded-2xl p-6 text-left mb-6">
      <div class="grid grid-cols-2 gap-4 text-sm">
        <div>
          <div class="opacity-60">Kode Pesanan</div>
          <div class="font-bold text-lg">{{ $order->code }}</div>
        </div>
        <div>
          <div class="opacity-60">Status</div>
          <div class="font-semibold capitalize">{{ $order->status }}</div>
        </div>
        <div>
          <div class="opacity-60">Nama</div>
          <div class="font-semibold">{{ $order->name }}</div>
        </div>
        <div>
          <div class="opacity-60">Email</div>
          <div class="font-semibold">{{ $order->email }}</div>
        </div>
      </div>
    </div>

    <div class="rounded-2xl border border-black/10 overflow-hidden mb-6">
      <div class="bg-[#2B1B12] text-[#F7F2EA] px-4 py-3 font-semibold">
        Detail Pesanan
      </div>
      <div class="p-4">
        @foreach($order->items as $item)
          <div class="flex justify-between py-2 border-b border-black/5 last:border-0">
            <div>
              <span class="font-semibold">{{ $item->product_name }}</span>
              <span class="opacity-60">x{{ $item->qty }}</span>
            </div>
            <div class="font-semibold">Rp {{ number_format($item->line_total, 0, ',', '.') }}</div>
          </div>
        @endforeach

        
        <div class="flex justify-between pt-4 mt-2 border-t border-black/10 font-bold text-lg">
          <span>Total</span>
          <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>

    <div class="bg-yellow-50 rounded-2xl p-4 text-sm text-yellow-800 mb-6">
      <strong>Pembayaran Manual:</strong> Silakan transfer ke rekening yang akan kami kirimkan via email.
    </div>

    <div class="flex gap-4 justify-center">
      <a href="{{ route('store.home') }}" 
         class="px-8 py-3 rounded-2xl bg-[#2B1B12] text-[#F7F2EA] font-semibold hover:opacity-90">
        Lanjut Belanja
      </a>
    </div>
  </div>
</div>
@endsection
