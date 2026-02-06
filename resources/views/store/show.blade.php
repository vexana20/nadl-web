@extends('layouts.store')

@section('content')
<div class="py-12 mx-auto max-w-7xl px-6">
  
  {{-- Breadcrumb --}}
  <nav class="mb-8">
    <a href="{{ route('store.home') }}" class="text-white/50 hover:text-[#c9a962] transition">← Back to Shop</a>
  </nav>

  <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
    
    {{-- Product Image --}}
    <div class="relative">
      <div class="aspect-[4/5] rounded-3xl overflow-hidden bg-white/5">
        @if($product->image)
          <img src="{{ asset('storage/' . $product->image) }}" 
               alt="{{ $product->name }}" 
               class="w-full h-full object-cover">
        @else
          <div class="w-full h-full flex items-center justify-center">
            <svg class="w-24 h-24 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
        @endif
      </div>

      {{-- Stock Badge --}}
      @if($product->stock <= 5 && $product->stock > 0)
        <div class="absolute top-6 left-6">
          <span class="px-4 py-2 rounded-full bg-amber-500 text-black font-bold text-sm">
            Only {{ $product->stock }} left!
          </span>
        </div>
      @elseif($product->stock == 0)
        <div class="absolute top-6 left-6">
          <span class="px-4 py-2 rounded-full bg-red-500 text-white font-bold text-sm">
            Out of Stock
          </span>
        </div>
      @endif
    </div>

    {{-- Product Info --}}
    <div class="flex flex-col">
      <div class="flex-1">
        {{-- Category Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 mb-6">
          <span class="w-2 h-2 rounded-full bg-[#c9a962]"></span>
          <span class="text-sm font-medium text-white/70">New Arrival</span>
        </div>

        {{-- Title & Price --}}
        <h1 class="text-4xl lg:text-5xl font-black text-white leading-tight">
          {{ $product->name }}
        </h1>
        <p class="mt-4 text-3xl font-bold gradient-text">
          IDR {{ number_format($product->price, 0, ',', '.') }}
        </p>

        {{-- Description --}}
        <div class="mt-8 prose prose-invert prose-sm max-w-none">
          <p class="text-white/70 leading-relaxed text-lg">
            {{ $product->description ?: 'Premium Y2K streetwear dengan kualitas terbaik. Material nyaman dan desain yang bikin kamu stand out dari crowd.' }}
          </p>
        </div>

        {{-- Available Sizes --}}
        @if($product->available_sizes && count($product->available_sizes) > 0)
        <div class="mt-8">
          <h3 class="text-sm font-semibold text-white/70 uppercase tracking-wider mb-4">Available Sizes</h3>
          <div class="flex flex-wrap gap-3">
            @foreach($product->available_sizes as $size)
              <span class="px-5 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white font-medium text-sm hover:border-[#c9a962] hover:bg-[#c9a962]/10 transition cursor-pointer">
                {{ $size }}
              </span>
            @endforeach
          </div>
        </div>
        @endif

        {{-- Available Colors --}}
        @if($product->available_colors && count($product->available_colors) > 0)
        <div class="mt-8">
          <h3 class="text-sm font-semibold text-white/70 uppercase tracking-wider mb-4">Available Colors</h3>
          <div class="flex flex-wrap gap-3">
            @foreach($product->available_colors as $color)
              <span class="w-10 h-10 rounded-full border-2 border-white/30 hover:border-[#c9a962] transition cursor-pointer hover:scale-110" 
                    style="background-color: {{ $color }};"
                    title="{{ ucfirst($color) }}"></span>
            @endforeach
          </div>
        </div>
        @endif

        {{-- Product Details --}}
        <div class="mt-8 space-y-4">
          <div class="flex items-center justify-between py-4 border-b border-white/10">
            <span class="text-white/50">Availability</span>
            @if($product->stock > 0)
              <span class="text-emerald-400 font-semibold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                In Stock ({{ $product->stock }} available)
              </span>
            @else
              <span class="text-red-400 font-semibold">Out of Stock</span>
            @endif
          </div>
          <div class="flex items-center justify-between py-4 border-b border-white/10">
            <span class="text-white/50">SKU</span>
            <span class="text-white font-mono">{{ strtoupper($product->slug) }}</span>
          </div>
          <div class="flex items-center justify-between py-4 border-b border-white/10">
            <span class="text-white/50">Shipping</span>
            <span class="text-white">Free shipping over IDR 500K</span>
          </div>
        </div>
      </div>

      {{-- Actions --}}
      <div class="mt-10 space-y-4">
        @if($product->stock > 0)
          <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <button type="submit" 
                    class="w-full btn-primary py-4 rounded-full text-black font-bold text-lg flex items-center justify-center gap-3 animate-glow">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
              </svg>
              Add to Cart
            </button>
          </form>
        @else
          <button disabled class="w-full py-4 rounded-full bg-white/10 text-white/50 font-bold text-lg cursor-not-allowed">
            Out of Stock
          </button>
        @endif

        <a href="{{ route('cart.index') }}" 
           class="w-full py-4 rounded-full border border-white/20 text-white font-semibold flex items-center justify-center gap-3 hover:bg-white/10 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          View Cart
        </a>
      </div>

      {{-- Trust Badges --}}
      <div class="mt-10 grid grid-cols-3 gap-4">
        <div class="text-center p-4 rounded-2xl bg-white/5">
          <svg class="w-6 h-6 text-[#c9a962] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
          </svg>
          <span class="text-xs text-white/50">Free Shipping</span>
        </div>
        <div class="text-center p-4 rounded-2xl bg-white/5">
          <svg class="w-6 h-6 text-[#c9a962] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
          </svg>
          <span class="text-xs text-white/50">Secure Payment</span>
        </div>
        <div class="text-center p-4 rounded-2xl bg-white/5">
          <svg class="w-6 h-6 text-[#c9a962] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          <span class="text-xs text-white/50">Easy Returns</span>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
