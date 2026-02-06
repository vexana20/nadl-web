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
    <h1 class="text-3xl font-black text-white mt-4">Select Payment Method</h1>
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
        <div class="w-16 h-16 rounded-2xl bg-[#c9a962]/20 flex items-center justify-center">
          <svg class="w-8 h-8 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
          </svg>
        </div>
      </div>
    </div>

    {{-- Payment Methods Form --}}
    <form method="POST" action="{{ route('payment.process', $order->code) }}" id="paymentForm">
      @csrf
      
      <div class="p-6 space-y-6">
        @foreach($paymentMethods as $methodKey => $method)
          <div>
            <h3 class="font-bold text-lg mb-4 flex items-center gap-3 text-white">
              <span class="text-2xl">{{ $method['icon'] }}</span>
              {{ $method['name'] }}
            </h3>
            
            <div class="grid grid-cols-2 gap-3">
              @foreach($method['options'] as $optionKey => $option)
                <label class="payment-option cursor-pointer group">
                  <input type="radio" name="payment_channel" value="{{ $optionKey }}" 
                         data-method="{{ $methodKey }}"
                         class="hidden peer" required>
                  <div class="p-4 rounded-2xl border border-white/10 bg-white/5 
                              hover:border-[#c9a962]/50 hover:bg-white/10
                              peer-checked:border-[#c9a962] peer-checked:bg-[#c9a962]/10 
                              transition-all duration-300 relative overflow-hidden">
                    {{-- Glow effect when selected --}}
                    <div class="absolute inset-0 bg-gradient-to-r from-[#c9a962]/0 via-[#c9a962]/10 to-[#c9a962]/0 
                                opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                    
                    <div class="relative">
                      <div class="font-semibold text-white group-hover:text-[#c9a962] transition">
                        {{ $option['name'] }}
                      </div>
                      {{-- Check icon --}}
                      <div class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-[#c9a962] 
                                  flex items-center justify-center opacity-0 peer-checked:opacity-100 scale-0 peer-checked:scale-100 transition-all">
                        <svg class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </label>
              @endforeach
            </div>
          </div>
          
          @if(!$loop->last)
            <div class="border-t border-white/10"></div>
          @endif
        @endforeach
      </div>

      <input type="hidden" name="payment_method" id="paymentMethod" value="">

      {{-- Submit Button --}}
      <div class="p-6 bg-white/5 border-t border-white/10">
        <button type="submit" 
                class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#c9a962] to-[#a88b45] text-black font-bold text-lg 
                       hover:shadow-lg hover:shadow-[#c9a962]/30 hover:-translate-y-0.5
                       disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-none
                       transition-all duration-300 flex items-center justify-center gap-3"
                id="payButton" disabled>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
          Pay Now
        </button>
        
        {{-- Security Badge --}}
        <div class="flex items-center justify-center gap-2 mt-4">
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
          </svg>
          <span class="text-white/40 text-sm">Secure & Encrypted Payment</span>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('input[name="payment_channel"]').forEach(input => {
  input.addEventListener('change', function() {
    document.getElementById('paymentMethod').value = this.dataset.method;
    document.getElementById('payButton').disabled = false;
    
    // Add visual feedback
    document.querySelectorAll('.payment-option > div').forEach(div => {
      div.classList.remove('ring-2', 'ring-[#c9a962]');
    });
    this.nextElementSibling.classList.add('ring-2', 'ring-[#c9a962]');
  });
});
</script>
@endsection
