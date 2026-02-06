@extends('layouts.store')

@section('content')

@php
    $heroSlides = \App\Models\Setting::get('hero_slides', []);
    if (empty($heroSlides)) {
        $heroSlides = [
            ['title' => 'OWN THE SCENE', 'subtitle' => 'New Collection 2026', 'image' => '/images/hero/hero-main.jpg']
        ];
    }
@endphp

{{-- HERO SECTION WITH SLIDER --}}
<section x-data="{ 
    currentSlide: 0,
    slides: {{ json_encode($heroSlides) }},
    autoplay: null,
    startAutoplay() {
        this.autoplay = setInterval(() => { this.nextSlide() }, 5000);
    },
    stopAutoplay() {
        clearInterval(this.autoplay);
    },
    nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.slides.length;
    },
    prevSlide() {
        this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
    }
}" x-init="startAutoplay()" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()"
         class="relative min-h-[85vh] flex items-center overflow-hidden -mt-20 pt-20">
  
  {{-- Background Slides --}}
  <template x-for="(slide, index) in slides" :key="index">
    <div class="absolute inset-0 transition-opacity duration-1000" :class="currentSlide === index ? 'opacity-100 z-10' : 'opacity-0 z-0'">
      <template x-if="slide.image">
        <img :src="slide.image.startsWith('/') ? slide.image : '/storage/' + slide.image" 
             alt="Hero" 
             class="w-full h-full object-cover transform scale-105 transition-transform duration-[10s]"
             :class="currentSlide === index ? 'scale-100' : 'scale-105'"
             onerror="this.src='https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=1920&q=80'">
      </template>
      <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-transparent"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent"></div>
    </div>
  </template>

  {{-- Hero Content --}}
  <div class="relative z-20 mx-auto max-w-7xl px-6 py-20">
    <div class="max-w-2xl">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur mb-8 animate-fade-in">
        <span class="w-2 h-2 rounded-full bg-[#c9a962] animate-pulse"></span>
        <span class="text-sm font-medium text-white/80" x-text="slides[currentSlide].subtitle || 'New Collection 2026'">New Collection 2026</span>
      </div>

      <h1 class="text-5xl md:text-7xl font-black leading-[0.9] tracking-tight">
        <template x-if="slides[currentSlide].title">
          <span>
            <span class="gradient-text" x-text="slides[currentSlide].title.split(' ').slice(0,-1).join(' ') || 'OWN THE'"></span><br>
            <span class="text-white" x-text="slides[currentSlide].title.split(' ').slice(-1)[0] || 'SCENE'"></span>
          </span>
        </template>
        <template x-if="!slides[currentSlide].title">
          <span>
            <span class="gradient-text">OWN THE</span><br>
            <span class="text-white">SCENE</span>
          </span>
        </template>
      </h1>

      <p class="mt-6 text-lg text-white/70 max-w-md leading-relaxed animate-fade-in-delay">
        Y2K Streetwear essentials untuk kamu yang berani tampil beda. Retro vibes, modern style.
      </p>

      <div class="flex flex-wrap gap-4 mt-10">
        <a href="#new-drops" 
           class="btn-primary inline-flex items-center gap-3 px-8 py-4 rounded-full text-black font-bold tracking-wide group">
          SHOP NOW
          <svg class="w-5 h-5 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
          </svg>
        </a>
        <a href="#" 
           class="inline-flex items-center gap-3 px-8 py-4 rounded-full border border-white/30 text-white font-semibold hover:bg-white/10 transition group">
          View Lookbook
          <svg class="w-5 h-5 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
          </svg>
        </a>
      </div>

      {{-- Stats --}}
      <div class="flex gap-10 mt-16 pt-8 border-t border-white/10">
        <div class="animate-counter">
          <div class="text-3xl font-bold gradient-text">500+</div>
          <div class="text-sm text-white/50 mt-1">Products</div>
        </div>
        <div class="animate-counter" style="animation-delay: 0.1s">
          <div class="text-3xl font-bold gradient-text">10K+</div>
          <div class="text-sm text-white/50 mt-1">Happy Customers</div>
        </div>
        <div class="animate-counter" style="animation-delay: 0.2s">
          <div class="text-3xl font-bold gradient-text">4.9★</div>
          <div class="text-sm text-white/50 mt-1">Rating</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Slider Controls --}}
  @if(count($heroSlides) > 1)
  <div class="absolute bottom-20 right-6 md:right-12 z-20 flex flex-col items-center gap-4">
    <div class="flex gap-2">
      <template x-for="(slide, index) in slides" :key="index">
        <button @click="currentSlide = index" 
                class="w-3 h-3 rounded-full transition-all duration-300"
                :class="currentSlide === index ? 'bg-[#c9a962] w-8' : 'bg-white/30 hover:bg-white/50'"></button>
      </template>
    </div>
    <div class="flex gap-2">
      <button @click="prevSlide()" class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/10 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
      <button @click="nextSlide()" class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/10 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
  </div>
  @endif

  {{-- Scroll Indicator --}}
  <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 animate-bounce z-20">
    <span class="text-xs text-white/50 tracking-widest">SCROLL</span>
    <svg class="w-5 h-5 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
    </svg>
  </div>
</section>

{{-- CATEGORIES --}}
<section class="py-20 mx-auto max-w-7xl px-6">
  <div class="flex items-center justify-between mb-10">
    <h2 class="text-2xl font-bold">Shop by Category</h2>
    @if($currentCategory)
      <a href="{{ route('store.home') }}" class="text-[#c9a962] font-semibold hover:underline">View All →</a>
    @endif
  </div>

  @if($categories->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
      @foreach($categories as $cat)
        <a href="{{ route('store.home', ['category' => $cat->slug]) }}" 
           class="group relative rounded-3xl overflow-hidden aspect-[4/5] {{ $currentCategory && $currentCategory->id === $cat->id ? 'ring-2 ring-[#c9a962]' : '' }}">
          @if($cat->image)
            <img src="{{ asset('storage/' . $cat->image) }}" 
                 alt="{{ $cat->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
          @else
            <div class="w-full h-full bg-gradient-to-br from-[#c9a962]/20 to-[#c9a962]/5 flex items-center justify-center">
              <svg class="w-16 h-16 text-[#c9a962]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
            </div>
          @endif
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 md:p-8">
            <h3 class="text-xl md:text-2xl font-bold text-white mb-2">{{ $cat->name }}</h3>
            <div class="flex items-center justify-between">
              <span class="text-white/60 text-sm">{{ $cat->products_count }} Items</span>
              <span class="w-10 h-10 rounded-full bg-[#c9a962] flex items-center justify-center transform translate-x-4 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">
                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
              </span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  @else
    <div class="text-center py-12">
      <p class="text-white/50">Belum ada kategori tersedia.</p>
    </div>
  @endif
</section>

{{-- NEW DROPS --}}
<section id="new-drops" class="py-20 mx-auto max-w-7xl px-6">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
    <div>
      <span class="text-[#c9a962] font-semibold tracking-wider text-sm">
        @if($currentCategory)
          FILTERED BY CATEGORY
        @else
          LATEST ARRIVALS
        @endif
      </span>
      <h2 class="text-4xl font-black mt-2">
        @if($currentCategory)
          {{ $currentCategory->name }}
        @else
          New Drops
        @endif
      </h2>
      <p class="text-white/50 mt-2">
        @if($currentCategory)
          Showing {{ $products->total() }} products in this category
        @else
          Fresh styles just landed. Don't miss out.
        @endif
      </p>
    </div>

    {{-- Mobile Search --}}
    <form method="GET" action="{{ route('store.home') }}" class="md:hidden">
      @if($currentCategory)
        <input type="hidden" name="category" value="{{ $currentCategory->slug }}">
      @endif
      <input type="text" name="q" value="{{ request('q') }}" 
             placeholder="Search products..."
             class="w-full rounded-full bg-white/10 border border-white/10 px-5 py-3 text-sm text-white placeholder-white/50 outline-none focus:border-[#c9a962]/50 transition">
    </form>
  </div>

  {{-- Category Filter Pills --}}
  <div class="flex flex-wrap gap-2 mb-8">
    <a href="{{ route('store.home') }}" 
       class="px-4 py-2 rounded-full text-sm font-semibold transition {{ !$currentCategory ? 'bg-[#c9a962] text-black' : 'bg-white/10 text-white hover:bg-white/20' }}">
      Semua
    </a>
    @foreach($categories as $cat)
      <a href="{{ route('store.home', ['category' => $cat->slug]) }}" 
         class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $currentCategory && $currentCategory->id === $cat->id ? 'bg-[#c9a962] text-black' : 'bg-white/10 text-white hover:bg-white/20' }}">
        {{ $cat->name }}
      </a>
    @endforeach
  </div>

  {{-- Products Grid --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @forelse($products as $product)
      <div class="product-card group">
        {{-- Quick View Trigger - Links directly to product detail --}}
        <a href="{{ route('store.product.show', $product->slug) }}" class="relative cursor-pointer block">
          {{-- Image --}}
          <div class="relative rounded-3xl overflow-hidden aspect-[3/4] bg-white/5">
            @if($product->image)
              <img src="{{ asset('storage/'.$product->image) }}" 
                   alt="{{ $product->name }}"
                   class="product-image w-full h-full object-cover">
            @else
              <div class="w-full h-full flex items-center justify-center">
                <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
            @endif

            {{-- Overlay --}}
            <div class="product-overlay absolute inset-0 bg-black/40 flex items-center justify-center">
              <span class="px-6 py-3 rounded-full bg-white text-black font-semibold text-sm">
                View Details
              </span>
            </div>

            {{-- Stock Badge --}}
            @if($product->stock <= 5)
              <div class="absolute top-4 left-4">
                <span class="px-3 py-1.5 rounded-full bg-red-500/90 text-white text-xs font-bold">
                  Low Stock
                </span>
              </div>
            @endif
          </div>

          {{-- Info --}}
          <div class="mt-5">
            <h3 class="font-semibold text-white group-hover:text-[#c9a962] transition truncate">
              {{ $product->name }}
            </h3>
            <div class="flex items-center justify-between mt-2">
              <span class="text-lg font-bold gradient-text">
                IDR {{ number_format($product->price, 0, ',', '.') }}
              </span>
              <span class="text-white/40 text-sm">{{ $product->stock }} left</span>
            </div>
          </div>
        </a>

        {{-- Add to Cart --}}
        <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-4">
          @csrf
          <button type="submit" class="w-full py-3 rounded-full border border-white/20 text-white font-semibold text-sm hover:bg-white hover:text-black transition-all duration-300 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add to Cart
          </button>
        </form>
      </div>
    @empty
      <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-white/5 mx-auto mb-6 flex items-center justify-center">
          <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">No products found</h3>
        <p class="text-white/50">Check back soon for new arrivals!</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($products->hasPages())
    <div class="mt-12 flex justify-center">
      {{ $products->links() }}
    </div>
  @endif
</section>

{{-- FEATURES --}}
<section class="py-20 border-t border-white/10">
  <div class="mx-auto max-w-7xl px-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="text-center p-8 rounded-3xl bg-white/5 hover:bg-white/10 transition group">
        <div class="w-16 h-16 rounded-2xl bg-[#c9a962]/10 mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition">
          <svg class="w-8 h-8 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white mb-2">Free Shipping</h3>
        <p class="text-white/50 text-sm">Free shipping for orders over IDR 500K</p>
      </div>
      <div class="text-center p-8 rounded-3xl bg-white/5 hover:bg-white/10 transition group">
        <div class="w-16 h-16 rounded-2xl bg-[#c9a962]/10 mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition">
          <svg class="w-8 h-8 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white mb-2">Secure Payment</h3>
        <p class="text-white/50 text-sm">100% secure payment with Midtrans</p>
      </div>
      <div class="text-center p-8 rounded-3xl bg-white/5 hover:bg-white/10 transition group">
        <div class="w-16 h-16 rounded-2xl bg-[#c9a962]/10 mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition">
          <svg class="w-8 h-8 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white mb-2">Easy Returns</h3>
        <p class="text-white/50 text-sm">7 days hassle-free return policy</p>
      </div>
    </div>
  </div>
</section>

<style>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
  animation: fade-in 0.8s ease-out;
}

.animate-fade-in-delay {
  animation: fade-in 0.8s ease-out 0.2s backwards;
}

.animate-counter {
  animation: fade-in 0.8s ease-out backwards;
}
</style>

@endsection
