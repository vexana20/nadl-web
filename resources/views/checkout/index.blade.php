@extends('layouts.store')

@section('content')
<div class="py-12 mx-auto max-w-5xl px-6">
  
  {{-- Header --}}
  <div class="mb-10">
    <a href="{{ route('cart.index') }}" class="text-white/50 hover:text-[#c9a962] transition text-sm">
      ← Back to Cart
    </a>
    <h1 class="text-4xl font-black text-white mt-4">Checkout</h1>
    <p class="text-white/50 mt-2">Complete your order</p>
  </div>

  @if($errors->any())
    <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20">
      <ul class="text-red-400 text-sm space-y-1">
        @foreach($errors->all() as $error)
          <li class="flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ $error }}
          </li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="grid lg:grid-cols-3 gap-8">
    
    {{-- Checkout Form --}}
    <div class="lg:col-span-2">
      <form method="POST" action="{{ route('checkout.store') }}" class="space-y-8">
        @csrf
        
        {{-- Contact Info --}}
        <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
          <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-[#c9a962]/20 flex items-center justify-center text-[#c9a962]">1</div>
            Contact Information
          </h2>
          
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-white/70 mb-2">Full Name *</label>
              <input type="text" name="name" value="{{ old('name') }}" required
                     class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            </div>
            <div>
              <label class="block text-sm font-medium text-white/70 mb-2">Email *</label>
              <input type="email" name="email" value="{{ old('email') }}" required
                     class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            </div>
          </div>

          <div class="mt-4">
            <label class="block text-sm font-medium text-white/70 mb-2">Phone Number *</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+62..."
                   class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
          </div>
        </div>

        {{-- Shipping Address --}}
        <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
          <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-[#c9a962]/20 flex items-center justify-center text-[#c9a962]">2</div>
            Shipping Address
          </h2>

          <div>
            <label class="block text-sm font-medium text-white/70 mb-2">Street Address *</label>
            <textarea name="address_line" rows="2" required placeholder="Jl. Contoh No. 123"
                      class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition resize-none">{{ old('address_line') }}</textarea>
          </div>

          <div class="grid md:grid-cols-3 gap-4 mt-4">
            <div>
              <label class="block text-sm font-medium text-white/70 mb-2">City *</label>
              <input type="text" name="city" value="{{ old('city') }}" required placeholder="Jakarta"
                     class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            </div>
            <div>
              <label class="block text-sm font-medium text-white/70 mb-2">Province *</label>
              <input type="text" name="province" value="{{ old('province') }}" required placeholder="DKI Jakarta"
                     class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            </div>
            <div>
              <label class="block text-sm font-medium text-white/70 mb-2">Postal Code *</label>
              <input type="text" name="postal_code" value="{{ old('postal_code') }}" required placeholder="12345"
                     class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition">
            </div>
          </div>

          <div class="mt-4">
            <label class="block text-sm font-medium text-white/70 mb-2">Order Notes (optional)</label>
            <textarea name="notes" rows="2" placeholder="Special delivery instructions..."
                      class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder-white/30 outline-none focus:border-[#c9a962]/50 focus:bg-white/15 transition resize-none">{{ old('notes') }}</textarea>
          </div>
        </div>

        {{-- Submit --}}
        <button type="submit" 
                class="w-full btn-primary py-4 rounded-full text-black font-bold text-lg flex items-center justify-center gap-3">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
          </svg>
          Place Order
        </button>
      </form>
    </div>

    {{-- Order Summary --}}
    <div class="lg:col-span-1">
      <div class="sticky top-28 rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 p-6">
        <h2 class="text-lg font-bold text-white mb-6">Order Summary</h2>
        
        <div class="space-y-4 max-h-60 overflow-y-auto pr-2">
          @foreach($products as $item)
            <div class="flex gap-4">
              <div class="w-16 h-16 rounded-xl overflow-hidden bg-white/10 flex-shrink-0">
                @if($item['product']->image)
                  <img src="{{ asset('storage/'.$item['product']->image) }}" 
                       class="w-full h-full object-cover" alt="">
                @else
                  <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                @endif
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-medium text-white text-sm truncate">{{ $item['product']->name }}</p>
                <p class="text-white/40 text-xs mt-1">Qty: {{ $item['qty'] }}</p>
                <p class="text-[#c9a962] font-semibold text-sm mt-1">
                  IDR {{ number_format($item['subtotal'], 0, ',', '.') }}
                </p>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-6 pt-6 border-t border-white/10 space-y-3 text-sm">
          <div class="flex justify-between">
            <span class="text-white/50">Subtotal</span>
            <span class="text-white">IDR {{ number_format($total, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-white/50">Shipping</span>
            <span class="text-emerald-400">Free</span>
          </div>
          <div class="pt-4 border-t border-white/10">
            <div class="flex justify-between text-lg">
              <span class="font-bold text-white">Total</span>
              <span class="font-bold gradient-text">IDR {{ number_format($total, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>

        {{-- Security --}}
        <div class="mt-6 pt-6 border-t border-white/10 flex items-center justify-center gap-3">
          <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
          <span class="text-xs text-white/50">Your info is secure</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
