@extends('layouts.store', ['title' => 'Menunggu Pembayaran - NADL'])

@section('content')
<div class="max-w-2xl mx-auto text-center">
  <div class="rounded-3xl border border-black/10 bg-white p-10">
    
    <!-- Pending Icon -->
    <div class="w-20 h-20 mx-auto bg-yellow-100 rounded-full flex items-center justify-center mb-6">
      <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
    </div>

    <h1 class="text-2xl font-extrabold text-yellow-600 mb-2">Menunggu Pembayaran</h1>
    <p class="opacity-70 mb-6">Silakan selesaikan pembayaran Anda</p>

    <!-- Order Info -->
    <div class="bg-[#F7F2EA] rounded-2xl p-6 text-left mb-6">
      <div class="grid grid-cols-2 gap-4 text-sm">
        <div>
          <div class="opacity-60">Kode Pesanan</div>
          <div class="font-bold">{{ $order->code }}</div>
        </div>
        <div>
          <div class="opacity-60">Total</div>
          <div class="font-bold">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
        </div>
      </div>
    </div>

    <div class="bg-blue-50 rounded-2xl p-4 text-sm text-blue-800 mb-6">
      <strong>ℹ️ Info:</strong> Status pembayaran akan diupdate otomatis setelah pembayaran berhasil.
      Anda bisa menutup halaman ini dan cek email untuk konfirmasi.
    </div>

    <div class="flex gap-4 justify-center">
      <a href="{{ route('payment.show', $order->code) }}" 
         class="px-8 py-3 rounded-2xl bg-[#2B1B12] text-[#F7F2EA] font-semibold hover:opacity-90">
        Bayar Ulang
      </a>
      <a href="{{ route('store.home') }}" 
         class="px-8 py-3 rounded-2xl border border-black/10 hover:bg-black/5">
        Kembali ke Toko
      </a>
    </div>
  </div>
</div>
@endsection
