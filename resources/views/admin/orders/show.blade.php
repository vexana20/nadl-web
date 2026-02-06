@extends('admin.layouts.layout')
@section('title', 'Detail Pesanan - ' . $order->code)
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', 'Pesanan ' . $order->code)

@section('content')
<div class="space-y-6">

  {{-- Back Button & Status --}}
  <div class="flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}" 
       class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
      </svg>
      Kembali ke Daftar
    </a>
    <div>
      @if($order->status === 'paid')
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          Lunas
        </span>
      @elseif($order->status === 'pending')
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-amber-500/20 text-amber-400 border border-amber-500/30">
          <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
          Menunggu Pembayaran
        </span>
      @elseif($order->status === 'processing')
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-blue-500/20 text-blue-400 border border-blue-500/30">
          <span class="w-2 h-2 rounded-full bg-blue-400"></span>
          Sedang Diproses
        </span>
      @elseif($order->status === 'shipped')
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-purple-500/20 text-purple-400 border border-purple-500/30">
          <span class="w-2 h-2 rounded-full bg-purple-400"></span>
          Dalam Pengiriman
        </span>
      @elseif($order->status === 'completed')
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          Selesai
        </span>
      @else
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-red-500/20 text-red-400 border border-red-500/30">
          {{ ucfirst($order->status) }}
        </span>
      @endif
    </div>
  </div>

  <div class="grid lg:grid-cols-3 gap-6">
    {{-- Left Column --}}
    <div class="lg:col-span-2 space-y-6">
      
      {{-- Order Items --}}
      <div class="glass-card-light rounded-3xl p-6 border border-slate-200/50">
        <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
          </div>
          Item Pesanan
        </h2>
        
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="text-left text-xs uppercase tracking-wider text-white/50 border-b border-white/10">
                <th class="pb-4 pr-4">Produk</th>
                <th class="pb-4 pr-4 text-center">Qty</th>
                <th class="pb-4 pr-4 text-right">Harga</th>
                <th class="pb-4 text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody class="text-sm">
              @foreach($order->items as $item)
                <tr class="border-b border-white/10">
                  <td class="py-4 pr-4">
                    <span class="font-semibold text-white">{{ $item->product_name }}</span>
                  </td>
                  <td class="py-4 pr-4 text-center">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 text-[#c9a962] font-semibold">
                      {{ $item->qty }}
                    </span>
                  </td>
                  <td class="py-4 pr-4 text-right text-white/60">
                    Rp {{ number_format($item->price, 0, ',', '.') }}
                  </td>
                  <td class="py-4 text-right font-bold text-white">
                    Rp {{ number_format($item->line_total, 0, ',', '.') }}
                  </td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3" class="pt-6 text-right text-lg font-bold text-white">Grand Total</td>
                <td class="pt-6 text-right text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                  Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      {{-- Shipping Address --}}
      <div class="glass-card-light rounded-3xl p-6 border border-slate-200/50">
        <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
          </div>
          Alamat Pengiriman
        </h2>
        
        <div class="bg-white/5 rounded-2xl p-5 space-y-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center">
              <span class="text-sm font-bold text-black">{{ substr($order->name, 0, 1) }}</span>
            </div>
            <div>
              <p class="font-bold text-white">{{ $order->name }}</p>
              <p class="text-sm text-white/60">{{ $order->phone }}</p>
            </div>
          </div>
          <div class="pl-13 text-sm text-white/70 leading-relaxed">
            <p>{{ $order->address_line }}</p>
            <p>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
          </div>
        </div>

        @if($order->notes)
          <div class="mt-4 p-4 rounded-2xl bg-amber-50 border border-amber-200">
            <p class="text-sm font-semibold text-amber-800 mb-1">📝 Catatan:</p>
            <p class="text-sm text-amber-700">{{ $order->notes }}</p>
          </div>
        @endif
      </div>
    </div>

    {{-- Right Column --}}
    <div class="space-y-6">
      
      {{-- Order Summary --}}
      <div class="glass-card-light rounded-3xl p-6 border border-slate-200/50">
        <h2 class="text-lg font-bold text-white mb-6">Ringkasan</h2>
        
        <div class="space-y-4 text-sm">
          <div class="flex justify-between items-center pb-3 border-b border-white/10">
            <span class="text-white/50">Kode Pesanan</span>
            <span class="font-mono font-bold text-[#c9a962]">{{ $order->code }}</span>
          </div>
          <div class="flex justify-between items-center pb-3 border-b border-white/10">
            <span class="text-white/50">Tanggal</span>
            <span class="text-white">{{ $order->created_at->format('d M Y, H:i') }}</span>
          </div>
          <div class="flex justify-between items-center pb-3 border-b border-white/10">
            <span class="text-white/50">Email</span>
            <span class="text-white text-right">{{ $order->email }}</span>
          </div>
          <div class="flex justify-between items-center pb-3 border-b border-white/10">
            <span class="text-white/50">Metode Bayar</span>
            <span class="text-white">{{ $order->payment_method ?? '-' }}</span>
          </div>
          <div class="flex justify-between items-center pt-2">
            <span class="font-bold text-white">Grand Total</span>
            <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
              Rp {{ number_format($order->grand_total, 0, ',', '.') }}
            </span>
          </div>
        </div>
      </div>

      {{-- Update Status --}}
      <div class="glass-card-light rounded-3xl p-6 border border-slate-200/50">
        <h2 class="text-lg font-bold text-white mb-6">Update Status</h2>
        
        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
          @csrf
          @method('PATCH')
          <div class="space-y-4">
            <select name="status" class="w-full rounded-xl bg-white/5 border border-[#c9a962]/20 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-[#c9a962]/20 focus:border-[#c9a962]/50 transition">
              <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
              <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>💰 Lunas</option>
              <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>📦 Diproses</option>
              <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
              <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✅ Selesai</option>
              <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ Batal</option>
            </select>
            <button type="submit" class="w-full btn-primary rounded-xl py-3 text-sm font-bold text-white">
              Update Status
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>

</div>
@endsection
