@extends('layouts.store')

@section('content')
<div class="py-12 mx-auto max-w-5xl px-6">
  
  {{-- Header --}}
  <div class="mb-10">
    <a href="{{ route('store.home') }}" class="text-white/50 hover:text-[#c9a962] transition text-sm">
      ← Continue Shopping
    </a>
    <h1 class="text-4xl font-black text-white mt-4">Your Cart</h1>
    <p class="text-white/50 mt-2">Review your items before checkout</p>
  </div>

  @if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center gap-3">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      {{ session('success') }}
    </div>
  @endif

  @if(count($products) > 0)
    <div class="grid lg:grid-cols-3 gap-8">
      
      {{-- Cart Items --}}
      <div class="lg:col-span-2 space-y-4">
        @foreach($products as $item)
          <div class="rounded-3xl bg-white/5 border border-white/10 p-6 hover:bg-white/[0.07] transition">
            <div class="flex gap-6">
              {{-- Image --}}
              <div class="w-28 h-28 rounded-2xl overflow-hidden bg-white/5 flex-shrink-0">
                @if($item['product']->image)
                  <img src="{{ asset('storage/'.$item['product']->image) }}" 
                       class="w-full h-full object-cover" 
                       alt="{{ $item['product']->name }}">
                @else
                  <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                @endif
              </div>

              {{-- Details --}}
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <h3 class="font-semibold text-white truncate">{{ $item['product']->name }}</h3>
                    <p class="text-[#c9a962] font-medium mt-1">
                      IDR {{ number_format($item['product']->price, 0, ',', '.') }}
                    </p>
                  </div>
                  <form method="POST" action="{{ route('cart.remove', $item['product']->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 rounded-xl hover:bg-red-500/10 text-white/40 hover:text-red-400 transition">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </form>
                </div>

                {{-- Quantity --}}
                <div class="flex items-center justify-between mt-4">
                  <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                    <div class="flex items-center rounded-full bg-white/10 border border-white/10">
                      <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit();" 
                              class="w-10 h-10 flex items-center justify-center text-white/70 hover:text-white transition">−</button>
                      <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" 
                             class="w-12 text-center bg-transparent text-white font-semibold outline-none">
                      <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit();" 
                              class="w-10 h-10 flex items-center justify-center text-white/70 hover:text-white transition">+</button>
                    </div>
                  </form>
                  <p class="font-bold text-white text-lg">
                    IDR {{ number_format($item['subtotal'], 0, ',', '.') }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Order Summary --}}
      <div class="lg:col-span-1">
        <div class="sticky top-28 rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 p-6">
          <h2 class="text-lg font-bold text-white mb-6">Order Summary</h2>

          <div class="space-y-4 text-sm">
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

          <div class="mt-8 space-y-3">
            <a href="{{ route('checkout.index') }}" 
               class="w-full btn-primary py-4 rounded-full text-black font-bold text-sm flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
              </svg>
              Proceed to Checkout
            </a>
            <form method="POST" action="{{ route('cart.clear') }}">
              @csrf
              <button type="submit" class="w-full py-3 rounded-full border border-white/20 text-white/70 font-medium text-sm hover:bg-white/10 transition">
                Clear Cart
              </button>
            </form>
          </div>

          {{-- Trust --}}
          <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-center gap-3">
            <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span class="text-xs text-white/50">Secure Checkout with Midtrans</span>
          </div>
        </div>
      </div>

    </div>
  @else
    {{-- Empty Cart --}}
    <div class="rounded-3xl bg-white/5 border border-white/10 p-16 text-center">
      <div class="w-24 h-24 rounded-full bg-white/5 mx-auto mb-8 flex items-center justify-center">
        <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
      </div>
      <h3 class="text-xl font-bold text-white mb-2">Your cart is empty</h3>
      <p class="text-white/50 mb-8">Looks like you haven't added anything yet.</p>
      <a href="{{ route('store.home') }}" 
         class="inline-flex items-center gap-3 btn-primary px-8 py-4 rounded-full text-black font-bold">
        Start Shopping
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
        </svg>
      </a>
    </div>
  @endif
</div>
@endsection
