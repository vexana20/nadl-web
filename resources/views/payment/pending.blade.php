@extends('layouts.store', ['title' => 'Menunggu Pembayaran - NADL'])

@section('content')
<div class="py-12 mx-auto max-w-2xl px-6">
  <div class="rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 overflow-hidden">
    
    {{-- Header --}}
    <div class="p-6 bg-gradient-to-r from-amber-500/20 to-amber-500/5 border-b border-white/10">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 bg-amber-500/20 rounded-2xl flex items-center justify-center">
          <svg class="w-7 h-7 text-amber-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <div>
          <h1 class="text-xl font-bold text-white">Menunggu Pembayaran</h1>
          <p class="text-amber-400/80 text-sm">Selesaikan sebelum {{ $paymentDetails['expired_at'] }}</p>
        </div>
      </div>
    </div>

    {{-- Order Info --}}
    <div class="p-6 bg-white/5 border-b border-white/10">
      <div class="flex justify-between items-center mb-3">
        <span class="text-white/50 text-sm">Kode Pesanan</span>
        <span class="font-bold text-[#c9a962]">{{ $order->code }}</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-white/50 text-sm">Total Pembayaran</span>
        <span class="text-2xl font-bold gradient-text">Rp {{ number_format($paymentDetails['amount'], 0, ',', '.') }}</span>
      </div>
    </div>

    {{-- Payment Instructions --}}
    <div class="p-6">
      @if($paymentDetails['method'] === 'bank_transfer')
        <h3 class="font-bold text-lg mb-4 text-white flex items-center gap-2">
          <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
          </svg>
          Transfer ke {{ $paymentDetails['bank_name'] }}
        </h3>
        
        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center mb-6">
          <p class="text-white/50 text-sm mb-2">Nomor Virtual Account</p>
          <div class="flex items-center justify-center gap-3">
            <span class="text-2xl md:text-3xl font-mono font-bold tracking-wider text-white" id="vaNumber">{{ $paymentDetails['va_number'] }}</span>
            <button onclick="copyToClipboard('{{ $paymentDetails['va_number'] }}')" 
                    class="px-4 py-2 rounded-xl bg-[#c9a962] text-black text-sm font-semibold hover:bg-[#e8d5a3] transition">
              Copy
            </button>
          </div>
        </div>

        <div class="space-y-3 text-sm">
          <h4 class="font-semibold text-white">Cara Pembayaran:</h4>
          <ol class="list-decimal list-inside space-y-2 text-white/60">
            <li>Buka aplikasi {{ $paymentDetails['bank_name'] }} atau ATM</li>
            <li>Pilih Transfer > Virtual Account</li>
            <li>Masukkan nomor VA: <strong class="text-[#c9a962]">{{ $paymentDetails['va_number'] }}</strong></li>
            <li>Pastikan nama dan jumlah sudah sesuai</li>
            <li>Konfirmasi dan selesaikan pembayaran</li>
          </ol>
        </div>

      @elseif($paymentDetails['method'] === 'ewallet')
        <h3 class="font-bold text-lg mb-4 text-white flex items-center gap-2">
          <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
          </svg>
          Bayar dengan E-Wallet
        </h3>
        
        <div class="text-center space-y-4 mb-6">
          <p class="text-white/80">Silakan buka aplikasi e-wallet Anda dan selesaikan pembayaran.</p>
          <div class="flex flex-wrap justify-center gap-2 text-xs">
            <span class="px-3 py-1.5 rounded-full bg-orange-500/20 text-orange-400">ShopeePay</span>
            <span class="px-3 py-1.5 rounded-full bg-blue-500/20 text-blue-400">GoPay</span>
            <span class="px-3 py-1.5 rounded-full bg-purple-500/20 text-purple-400">OVO</span>
            <span class="px-3 py-1.5 rounded-full bg-blue-600/20 text-blue-400">DANA</span>
            <span class="px-3 py-1.5 rounded-full bg-red-500/20 text-red-400">LinkAja</span>
          </div>
        </div>

        @if(!empty($paymentDetails['deep_link']))
        <div class="text-center">
          <a href="{{ $paymentDetails['deep_link'] }}" 
             class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-emerald-500 text-white font-bold hover:bg-emerald-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
            </svg>
            Buka Aplikasi {{ ucfirst($paymentDetails['channel'] ?? 'E-Wallet') }}
          </a>
        </div>
        @endif

      @elseif($paymentDetails['method'] === 'convenience_store')
        <h3 class="font-bold text-lg mb-4 text-white flex items-center gap-2">
          <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
          </svg>
          Bayar di {{ $paymentDetails['store_name'] }}
        </h3>
        
        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center mb-6">
          <p class="text-white/50 text-sm mb-2">Kode Pembayaran</p>
          <div class="flex items-center justify-center gap-3">
            <span class="text-2xl font-mono font-bold tracking-wider text-white">{{ $paymentDetails['payment_code'] }}</span>
            <button onclick="copyToClipboard('{{ $paymentDetails['payment_code'] }}')" 
                    class="px-4 py-2 rounded-xl bg-[#c9a962] text-black text-sm font-semibold hover:bg-[#e8d5a3] transition">
              Copy
            </button>
          </div>
        </div>

        <div class="space-y-3 text-sm">
          <h4 class="font-semibold text-white">Cara Pembayaran:</h4>
          <ol class="list-decimal list-inside space-y-2 text-white/60">
            <li>Kunjungi {{ $paymentDetails['store_name'] }} terdekat</li>
            <li>Sampaikan ke kasir untuk pembayaran online</li>
            <li>Berikan kode: <strong class="text-[#c9a962]">{{ $paymentDetails['payment_code'] }}</strong></li>
            <li>Bayar sesuai jumlah</li>
            <li>Simpan struk sebagai bukti pembayaran</li>
          </ol>
        </div>
      @endif
    </div>

    {{-- Demo Mode: Simulasi Pembayaran --}}
    <div class="p-6 bg-amber-500/10 border-t border-white/10">
      <p class="text-sm text-amber-400 mb-3 text-center flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
        </svg>
        <strong>Mode Demo:</strong> Klik tombol di bawah untuk simulasi pembayaran berhasil
      </p>
      <form method="POST" action="{{ route('payment.confirm', $order->code) }}">
        @csrf
        <button type="submit" 
                class="w-full py-4 rounded-2xl bg-emerald-500 text-white font-bold hover:bg-emerald-600 transition flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          Konfirmasi Pembayaran (Demo)
        </button>
      </form>
    </div>

    {{-- Back Link --}}
    <div class="p-4 text-center border-t border-white/10">
      <a href="{{ route('store.home') }}" class="text-white/50 hover:text-[#c9a962] transition text-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Toko
      </a>
    </div>
  </div>
</div>

<script>
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(() => {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-4 right-4 px-6 py-3 rounded-xl bg-emerald-500 text-white font-semibold shadow-lg z-50 animate-fade-in';
    toast.textContent = 'Berhasil disalin!';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
  });
}
</script>

<style>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.3s ease-out;
}
</style>
@endsection
