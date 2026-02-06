@extends('layouts.store', ['title' => 'Pembayaran Berhasil - NADL'])

@section('content')
<div class="py-12 mx-auto max-w-2xl px-6">
  <div class="rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 overflow-hidden text-center">
    
    {{-- Success Animation --}}
    <div class="p-10 border-b border-white/10">
      <div class="w-24 h-24 mx-auto bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/30 animate-bounce-slow">
        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
        </svg>
      </div>

      <h1 class="text-3xl font-extrabold text-emerald-400 mb-2">Payment Successful!</h1>
      <p class="text-white/60">Your order is being processed</p>
    </div>

    {{-- Order Details --}}
    <div class="p-6 bg-white/5">
      <div class="grid grid-cols-2 gap-4 text-sm">
        <div class="text-left p-4 rounded-xl bg-white/5">
          <p class="text-white/50 text-xs uppercase tracking-wide mb-1">Order Code</p>
          <p class="font-bold text-[#c9a962] text-lg">{{ $order->code }}</p>
        </div>
        <div class="text-left p-4 rounded-xl bg-white/5">
          <p class="text-white/50 text-xs uppercase tracking-wide mb-1">Status</p>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 font-semibold text-sm">
            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
            Paid
          </div>
        </div>
        <div class="text-left p-4 rounded-xl bg-white/5">
          <p class="text-white/50 text-xs uppercase tracking-wide mb-1">Customer</p>
          <p class="font-semibold text-white">{{ $order->name }}</p>
        </div>
        <div class="text-left p-4 rounded-xl bg-white/5">
          <p class="text-white/50 text-xs uppercase tracking-wide mb-1">Total Paid</p>
          <p class="font-bold text-white text-lg">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
        </div>
      </div>
    </div>

    {{-- Order Items --}}
    <div class="p-6 border-t border-white/10 text-left">
      <h3 class="font-bold text-white mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-[#c9a962]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        Order Details
      </h3>
      <div class="space-y-2">
        @foreach($order->items as $item)
          <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
            <div>
              <span class="font-semibold text-white">{{ $item->product_name }}</span>
              <span class="text-white/50 ml-2">×{{ $item->qty }}</span>
            </div>
            <span class="font-semibold text-[#c9a962]">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Shipping Info --}}
    <div class="p-6 bg-blue-500/10 border-t border-white/10 text-left">
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center flex-shrink-0">
          <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
        </div>
        <div>
          <p class="font-semibold text-blue-400 mb-1">Shipping Address</p>
          <p class="text-white/70 text-sm">
            {{ $order->name }}<br>
            {{ $order->address_line }}<br>
            {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}<br>
            {{ $order->phone }}
          </p>
        </div>
      </div>
    </div>

    {{-- Next Steps --}}
    <div class="p-6 bg-amber-500/10 border-t border-white/10 text-left">
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center flex-shrink-0">
          <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
          </svg>
        </div>
        <div>
          <p class="font-semibold text-amber-400 mb-2">What's Next?</p>
          <ul class="text-white/60 text-sm space-y-1">
            <li>• Your order will be processed within 1-2 business days</li>
            <li>• You'll receive an email with shipping confirmation</li>
            <li>• Track your order status via email updates</li>
          </ul>
        </div>
      </div>
    </div>

    {{-- Action Button --}}
    <div class="p-6 border-t border-white/10">
      <a href="{{ route('store.home') }}" 
         class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-[#c9a962] to-[#a88b45] text-black font-bold 
                hover:shadow-lg hover:shadow-[#c9a962]/30 hover:-translate-y-0.5 transition-all duration-300">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        Continue Shopping
      </a>
    </div>
  </div>
</div>

<style>
@keyframes bounce-slow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-bounce-slow {
  animation: bounce-slow 2s ease-in-out 3;
}
</style>
@endsection
