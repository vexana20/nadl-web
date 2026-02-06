@extends('layouts.store', ['title' => 'Pembayaran - NADL'])

@section('content')
<div class="py-12 mx-auto max-w-2xl px-6">
  
  {{-- Header --}}
  <div class="mb-8">
    <a href="{{ route('store.home') }}" class="inline-flex items-center gap-2 text-white/50 hover:text-[#c9a962] transition text-sm">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
      </svg>
      Back to Shop
    </a>
    <h1 class="text-3xl font-black text-white mt-4">Complete Payment</h1>
    <p class="text-white/50 mt-2">Order: <span class="text-[#c9a962] font-medium">{{ $order->code }}</span></p>
  </div>

  {{-- Main Card --}}
  <div class="rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 overflow-hidden">
    
    {{-- Order Summary Header --}}
    <div class="p-6 bg-gradient-to-r from-[#c9a962]/20 to-[#c9a962]/5 border-b border-white/10">
      <div class="flex justify-between items-center">
        <div>
          <p class="text-white/60 text-sm">Total Payment</p>
          <p class="text-3xl font-black gradient-text mt-1">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
        </div>
        <div class="w-16 h-16 rounded-2xl bg-[#c9a962]/20 flex items-center justify-center animate-pulse">
          <svg class="w-8 h-8 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
          </svg>
        </div>
      </div>
    </div>

    {{-- Order Items --}}
    <div class="p-6 border-b border-white/10">
      <h3 class="font-bold text-white mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        Order Details
      </h3>
      <div class="space-y-3">
        @foreach($order->items as $item)
          <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
              </div>
              <div>
                <p class="font-semibold text-white">{{ $item->product_name }}</p>
                <p class="text-white/50 text-sm">Qty: {{ $item->qty }}</p>
              </div>
            </div>
            <span class="font-bold text-[#c9a962]">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Midtrans Pay Button --}}
    <div class="p-6">
      @if($snapToken)
        <button id="pay-button" 
                class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#c9a962] to-[#a88b45] text-black font-bold text-lg 
                       hover:shadow-lg hover:shadow-[#c9a962]/30 hover:-translate-y-0.5
                       transition-all duration-300 flex items-center justify-center gap-3">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          Pay Now
        </button>
      @else
        <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-center">
          <svg class="w-10 h-10 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
          <p class="font-semibold text-red-400">Failed to load payment</p>
          <p class="text-red-400/70 text-sm mt-1">Please try again or contact support</p>
        </div>
        <a href="{{ route('payment.show', $order->code) }}" 
           class="block w-full py-4 rounded-2xl bg-white/10 border border-white/20 text-white font-bold text-lg text-center mt-4 
                  hover:bg-white/20 transition-all">
          Try Again
        </a>
      @endif
      
      {{-- Powered by Midtrans --}}
      <div class="flex items-center justify-center gap-2 mt-6">
        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
        </svg>
        <span class="text-white/40 text-sm">Powered by <strong class="text-white/60">Midtrans</strong> • Secure Payment</span>
      </div>
    </div>

    {{-- Shipping Info --}}
    <div class="p-6 bg-white/5 border-t border-white/10">
      <h3 class="font-bold text-white mb-3 flex items-center gap-2">
        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        Shipping Address
      </h3>
      <div class="p-4 rounded-xl bg-white/5 border border-white/10">
        <p class="font-semibold text-white">{{ $order->name }}</p>
        <p class="text-white/60 text-sm mt-1">
          {{ $order->address_line }}<br>
          {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}<br>
          {{ $order->phone }}
        </p>
      </div>
    </div>
  </div>
</div>

@if($snapToken)
<!-- Midtrans Snap JS -->
<script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
        data-client-key="{{ $clientKey }}"></script>

<script>
  document.getElementById('pay-button').addEventListener('click', function() {
    // Add loading state
    const btn = this;
    const originalContent = btn.innerHTML;
    btn.innerHTML = `
      <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      Processing...
    `;
    btn.disabled = true;
    
    snap.pay('{{ $snapToken }}', {
      onSuccess: function(result) {
        window.location.href = '{{ route('payment.finish', $order->code) }}?transaction_status=settlement';
      },
      onPending: function(result) {
        window.location.href = '{{ route('payment.finish', $order->code) }}?transaction_status=pending';
      },
      onError: function(result) {
        btn.innerHTML = originalContent;
        btn.disabled = false;
        alert('Payment failed. Please try again.');
      },
      onClose: function() {
        btn.innerHTML = originalContent;
        btn.disabled = false;
      }
    });
  });
</script>
@endif
@endsection
