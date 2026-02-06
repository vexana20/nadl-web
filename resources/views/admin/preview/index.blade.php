@extends('admin.layouts.layout')
@section('title', 'Responsive Preview')
@section('page-title', 'Responsive Preview')
@section('page-subtitle', 'Lihat tampilan store di berbagai perangkat')

@section('content')
<div x-data="{ 
    currentDevice: '{{ request('device', 'desktop') }}',
    devices: {
        mobile: { width: 375, height: 667, name: 'iPhone SE', icon: 'phone' },
        tablet: { width: 768, height: 1024, name: 'iPad', icon: 'tablet' },
        desktop: { width: '100%', height: 800, name: 'Desktop', icon: 'desktop' }
    },
    url: '{{ route('store.home') }}',
    rotate: false
}" class="space-y-6">

    <!-- Device Selector -->
    <div class="glass-card rounded-3xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold" style="color: var(--nadl-text)">Pratinjau Responsif</h2>
                <p class="text-sm" style="color: var(--nadl-text-muted)">Lihat store dalam berbagai ukuran layar</p>
            </div>
            
            <div class="flex items-center gap-2">
                <!-- Device Buttons -->
                <div class="flex rounded-2xl p-1" style="background: var(--nadl-surface-2)">
                    <button @click="currentDevice = 'mobile'" 
                            class="flex items-center gap-2 px-4 py-2 rounded-xl transition text-sm font-medium"
                            :class="currentDevice === 'mobile' ? 'bg-[#c9a962] text-black' : 'hover:bg-white/10'"
                            :style="currentDevice !== 'mobile' ? 'color: var(--nadl-text-muted)' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Mobile
                    </button>
                    
                    <button @click="currentDevice = 'tablet'" 
                            class="flex items-center gap-2 px-4 py-2 rounded-xl transition text-sm font-medium"
                            :class="currentDevice === 'tablet' ? 'bg-[#c9a962] text-black' : 'hover:bg-white/10'"
                            :style="currentDevice !== 'tablet' ? 'color: var(--nadl-text-muted)' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Tablet
                    </button>
                    
                    <button @click="currentDevice = 'desktop'" 
                            class="flex items-center gap-2 px-4 py-2 rounded-xl transition text-sm font-medium"
                            :class="currentDevice === 'desktop' ? 'bg-[#c9a962] text-black' : 'hover:bg-white/10'"
                            :style="currentDevice !== 'desktop' ? 'color: var(--nadl-text-muted)' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Desktop
                    </button>
                </div>

                <!-- Rotate (for mobile/tablet) -->
                <button x-show="currentDevice !== 'desktop'" @click="rotate = !rotate"
                        class="p-2 rounded-xl transition"
                        :class="rotate ? 'bg-[#c9a962] text-black' : ''"
                        :style="!rotate ? 'background: var(--nadl-surface-2); color: var(--nadl-text-muted)' : ''"
                        title="Rotate">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>

                <!-- Open in new tab -->
                <a :href="url" target="_blank"
                   class="flex items-center gap-2 px-4 py-2 rounded-xl transition text-sm font-medium"
                   style="background: var(--nadl-surface-2); color: var(--nadl-text-muted)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    Buka di Tab Baru
                </a>
            </div>
        </div>

        <!-- URL Bar -->
        <div class="mt-4 flex items-center gap-3">
            <div class="flex-1 flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background: var(--nadl-surface-2)">
                <svg class="w-4 h-4" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                </svg>
                <input type="text" x-model="url" 
                       class="flex-1 bg-transparent outline-none text-sm"
                       style="color: var(--nadl-text)"
                       @keydown.enter="$refs.previewFrame.src = url">
            </div>
            <button @click="$refs.previewFrame.src = url" 
                    class="px-4 py-2.5 rounded-xl btn-primary text-sm font-semibold">
                Load
            </button>
        </div>

        <!-- Device Info -->
        <div class="mt-4 flex items-center justify-between text-xs" style="color: var(--nadl-text-dim)">
            <span x-text="devices[currentDevice].name"></span>
            <span x-text="currentDevice === 'desktop' ? 'Full Width' : (rotate ? devices[currentDevice].height + ' × ' + devices[currentDevice].width + 'px' : devices[currentDevice].width + ' × ' + devices[currentDevice].height + 'px')"></span>
        </div>
    </div>

    <!-- Preview Frame -->
    <div class="flex justify-center">
        <div class="relative transition-all duration-500"
             :style="{
                width: currentDevice === 'desktop' ? '100%' : (rotate ? devices[currentDevice].height + 'px' : devices[currentDevice].width + 'px'),
                maxWidth: '100%'
             }">
            
            <!-- Device Frame (Mobile/Tablet) -->
            <div x-show="currentDevice !== 'desktop'" 
                 class="relative rounded-[40px] p-3 transition-all duration-500"
                 :class="darkMode ? 'bg-gray-800' : 'bg-gray-900'"
                 :style="{ height: rotate ? (devices[currentDevice].width + 80) + 'px' : (devices[currentDevice].height + 80) + 'px' }">
                
                <!-- Notch (for mobile) -->
                <div x-show="currentDevice === 'mobile'" 
                     class="absolute top-4 left-1/2 -translate-x-1/2 w-20 h-6 rounded-full bg-black z-10"></div>
                
                <!-- Home Indicator -->
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-32 h-1 rounded-full bg-white/30"></div>
                
                <!-- Screen -->
                <div class="w-full h-full rounded-[32px] overflow-hidden bg-white">
                    <iframe x-ref="previewFrame" :src="url" class="w-full h-full border-0"></iframe>
                </div>
            </div>

            <!-- Desktop Frame -->
            <div x-show="currentDevice === 'desktop'" class="rounded-2xl overflow-hidden border" style="border-color: var(--nadl-border); height: 700px;">
                <iframe x-ref="previewFrame" :src="url" class="w-full h-full border-0"></iframe>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="glass-card rounded-3xl p-6">
        <h3 class="text-sm font-semibold mb-4" style="color: var(--nadl-text-muted)">HALAMAN CEPAT</h3>
        <div class="flex flex-wrap gap-2">
            <button @click="url = '{{ route('store.home') }}'; $refs.previewFrame.src = url"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition"
                    style="background: var(--nadl-surface-2); color: var(--nadl-text)">
                Home
            </button>
            <button @click="url = '{{ route('cart.index') }}'; $refs.previewFrame.src = url"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition"
                    style="background: var(--nadl-surface-2); color: var(--nadl-text)">
                Cart
            </button>
            <button @click="url = '{{ route('checkout.index') }}'; $refs.previewFrame.src = url"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition"
                    style="background: var(--nadl-surface-2); color: var(--nadl-text)">
                Checkout
            </button>
        </div>
    </div>
</div>
@endsection
