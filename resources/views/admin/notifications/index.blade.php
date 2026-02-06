@extends('admin.layouts.layout')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Semua notifikasi sistem')

@section('content')
<div class="space-y-6">
    
    <!-- Actions -->
    <div class="flex items-center justify-between">
        <span class="text-sm" style="color: var(--nadl-text-dim)">{{ $notifications->total() }} notifikasi</span>
        
        @if($notifications->count() > 0)
        <div class="flex gap-3">
            <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg border transition hover:border-[#c9a962] hover:text-[#c9a962]"
                        style="border-color: var(--nadl-border); color: var(--nadl-text)">
                    Tandai Semua Dibaca
                </button>
            </form>
            <form action="{{ route('admin.notifications.clear-all') }}" method="POST" onsubmit="return confirm('Hapus semua notifikasi?')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition">
                    Hapus Semua
                </button>
            </form>
        </div>
        @endif
    </div>
    
    <!-- Notifications List -->
    <div class="glass-card rounded-2xl overflow-hidden">
        @forelse($notifications as $notification)
        <div class="flex items-start gap-4 p-5 border-b transition hover:bg-white/5 {{ !$notification->is_read ? 'bg-[#c9a962]/5' : '' }}"
             style="border-color: var(--nadl-border)">
            <!-- Icon -->
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                {{ $notification->type === 'order' ? 'bg-blue-500/20 text-blue-400' : '' }}
                {{ $notification->type === 'stock' ? 'bg-amber-500/20 text-amber-400' : '' }}
                {{ $notification->type === 'system' ? 'bg-purple-500/20 text-purple-400' : '' }}">
                @if($notification->type === 'order')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                @elseif($notification->type === 'stock')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                @else
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                @endif
            </div>
            
            <!-- Content -->
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h4 class="font-semibold {{ !$notification->is_read ? '' : '' }}" style="color: var(--nadl-text)">
                            {{ $notification->title }}
                            @if(!$notification->is_read)
                            <span class="inline-block w-2 h-2 rounded-full bg-[#c9a962] ml-2"></span>
                            @endif
                        </h4>
                        <p class="text-sm mt-1" style="color: var(--nadl-text-muted)">{{ $notification->message }}</p>
                        <p class="text-xs mt-2 text-[#c9a962]">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg hover:bg-red-500/20 text-red-400 transition opacity-50 hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="py-16 text-center" style="color: var(--nadl-text-dim)">
            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <h3 class="font-bold text-lg mb-2" style="color: var(--nadl-text)">Tidak ada notifikasi</h3>
            <p class="text-sm">Notifikasi baru akan muncul di sini</p>
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="flex justify-center">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
