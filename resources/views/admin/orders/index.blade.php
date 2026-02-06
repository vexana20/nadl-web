@extends('admin.layouts.layout')
@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')
@section('page-subtitle', 'Lihat dan kelola semua pesanan masuk')

@section('content')
<div class="space-y-6">

  {{-- Stats --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="stat-card rounded-2xl p-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-500 to-slate-600 flex items-center justify-center flex-shrink-0">
          <span class="text-xl text-white">📦</span>
        </div>
        <div class="min-w-0">
          <p class="text-2xl font-bold" style="color: var(--nadl-text)">{{ $totalOrders }}</p>
          <p class="text-xs" style="color: var(--nadl-text-muted)">Total Pesanan</p>
        </div>
      </div>
    </div>
    <div class="stat-card rounded-2xl p-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center flex-shrink-0">
          <span class="text-xl text-white">⏳</span>
        </div>
        <div class="min-w-0">
          <p class="text-2xl font-bold text-amber-500">{{ $pendingOrders }}</p>
          <p class="text-xs" style="color: var(--nadl-text-muted)">Pending</p>
        </div>
      </div>
    </div>
    <div class="stat-card rounded-2xl p-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center flex-shrink-0">
          <span class="text-xl text-white">✅</span>
        </div>
        <div class="min-w-0">
          <p class="text-2xl font-bold text-emerald-500">{{ $paidOrders }}</p>
          <p class="text-xs" style="color: var(--nadl-text-muted)">Lunas</p>
        </div>
      </div>
    </div>
  </div>

  {{-- Filter & Search --}}
  <div class="glass-card rounded-2xl p-4 sm:p-5">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 sm:items-end">
      <div class="flex-1 min-w-0">
        <label class="block text-xs font-semibold mb-2" style="color: var(--nadl-text-muted)">Cari pesanan</label>
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="Kode, nama, email..."
               class="w-full rounded-xl border border-[#c9a962]/20 px-4 py-3 text-sm placeholder-gray-400 outline-none focus:ring-2 focus:ring-[#c9a962]/20 focus:border-[#c9a962]/50 transition"
               style="background: var(--nadl-surface); color: var(--nadl-text)">
      </div>
      <div class="sm:w-auto">
        <label class="block text-xs font-semibold mb-2" style="color: var(--nadl-text-muted)">Status</label>
        <select name="status" class="w-full sm:w-auto rounded-xl border border-[#c9a962]/20 px-4 py-3 text-sm focus:ring-2 focus:ring-[#c9a962]/20 focus:border-[#c9a962]/50 transition"
                style="background: var(--nadl-surface); color: var(--nadl-text)">
          <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
          <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>💰 Lunas</option>
          <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>📦 Diproses</option>
          <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>✅ Selesai</option>
          <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>❌ Batal</option>
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="flex-1 sm:flex-none btn-primary rounded-xl px-6 py-3 text-sm font-semibold">
          Filter
        </button>
        @if(request('search') || request('status'))
          <a href="{{ route('admin.orders.index') }}" class="px-4 py-3 text-sm hover:text-[#c9a962] rounded-xl border transition" 
             style="color: var(--nadl-text-muted); border-color: var(--nadl-border)">
            Reset
          </a>
        @endif
      </div>
    </form>
  </div>

  {{-- Orders List - Mobile Card View --}}
  <div class="lg:hidden space-y-4">
    @forelse($orders as $order)
      <div class="glass-card rounded-2xl p-4 space-y-3">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <span class="font-mono font-bold text-[#c9a962] text-sm">{{ $order->code }}</span>
            <div class="font-semibold mt-1" style="color: var(--nadl-text)">{{ $order->name }}</div>
            <div class="text-xs" style="color: var(--nadl-text-muted)">{{ $order->email }}</div>
          </div>
          {{-- Status Dropdown Mobile --}}
          <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex-shrink-0">
            @csrf @method('PATCH')
            <select name="status" onchange="this.form.submit()" 
                    class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 cursor-pointer appearance-none
                    @if($order->status === 'paid') bg-emerald-100 text-emerald-700
                    @elseif($order->status === 'pending') bg-amber-100 text-amber-700
                    @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-700
                    @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                    @else bg-red-100 text-red-700 @endif">
              <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
              <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>💰 Lunas</option>
              <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>📦 Diproses</option>
              <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
              <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✅ Selesai</option>
              <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ Batal</option>
            </select>
          </form>
        </div>
        <div class="flex items-center justify-between pt-3 border-t" style="border-color: var(--nadl-border)">
          <div>
            <div class="font-bold" style="color: var(--nadl-text)">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
            <div class="text-xs" style="color: var(--nadl-text-dim)">{{ $order->created_at->format('d M Y, H:i') }}</div>
          </div>
          <a href="{{ route('admin.orders.show', $order) }}"
             class="inline-flex items-center gap-2 btn-primary rounded-xl px-4 py-2 text-xs font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            Detail
          </a>
        </div>
      </div>
    @empty
      <div class="glass-card rounded-2xl p-8 text-center">
        <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center" style="background: var(--nadl-surface-2)">
          <svg class="w-8 h-8" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
          </svg>
        </div>
        <div style="color: var(--nadl-text-muted)">Belum ada pesanan</div>
      </div>
    @endforelse
  </div>

  {{-- Orders Table - Desktop View --}}
  <div class="hidden lg:block glass-card rounded-3xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="text-left text-xs uppercase tracking-wider" style="background: var(--nadl-surface-2); color: var(--nadl-text-muted)">
            <th class="px-6 py-4">Kode</th>
            <th class="px-6 py-4">Pelanggan</th>
            <th class="px-6 py-4">Total</th>
            <th class="px-6 py-4">Status</th>
            <th class="px-6 py-4">Tanggal</th>
            <th class="px-6 py-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm divide-y" style="border-color: var(--nadl-border)">
          @forelse($orders as $order)
            <tr class="transition" style="border-color: var(--nadl-border)">
              <td class="px-6 py-5">
                <span class="font-mono font-bold text-[#c9a962]">{{ $order->code }}</span>
              </td>
              <td class="px-6 py-5">
                <div class="font-semibold" style="color: var(--nadl-text)">{{ $order->name }}</div>
                <div class="text-xs mt-0.5" style="color: var(--nadl-text-muted)">{{ $order->email }}</div>
              </td>
              <td class="px-6 py-5 font-bold" style="color: var(--nadl-text)">
                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
              </td>
              <td class="px-6 py-5">
                {{-- Status Dropdown Desktop --}}
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline-block">
                  @csrf @method('PATCH')
                  <select name="status" onchange="this.form.submit()" 
                          class="text-xs font-semibold rounded-full px-3 py-1.5 border-0 cursor-pointer pr-8
                          @if($order->status === 'paid') bg-emerald-100 text-emerald-700
                          @elseif($order->status === 'pending') bg-amber-100 text-amber-700
                          @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                          @elseif($order->status === 'shipped') bg-purple-100 text-purple-700
                          @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                          @else bg-red-100 text-red-700 @endif">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>💰 Lunas</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>📦 Diproses</option>
                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ Batal</option>
                  </select>
                </form>
              </td>
              <td class="px-6 py-5" style="color: var(--nadl-text-muted)">
                {{ $order->created_at->format('d M Y, H:i') }}
              </td>
              <td class="px-6 py-5 text-right">
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="inline-flex items-center gap-2 btn-primary rounded-xl px-4 py-2 text-xs font-semibold">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  Detail
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-16 text-center">
                <div class="flex flex-col items-center gap-4">
                  <div class="w-16 h-16 rounded-full flex items-center justify-center" style="background: var(--nadl-surface-2)">
                    <svg class="w-8 h-8" style="color: var(--nadl-text-dim)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                  </div>
                  <div style="color: var(--nadl-text-muted)">Belum ada pesanan</div>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
      <div class="px-6 py-4 border-t" style="background: var(--nadl-surface-2); border-color: var(--nadl-border)">
        {{ $orders->withQueryString()->links() }}
      </div>
    @endif
  </div>

  {{-- Mobile Pagination --}}
  @if($orders->hasPages())
    <div class="lg:hidden glass-card rounded-2xl p-4">
      {{ $orders->withQueryString()->links() }}
    </div>
  @endif

</div>

{{-- Status Legend --}}
<div class="mt-8 glass-card rounded-2xl p-4 sm:p-6">
  <h4 class="text-sm font-semibold mb-4" style="color: var(--nadl-text)">Keterangan Status:</h4>
  <div class="flex flex-wrap gap-3 text-xs">
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-100 text-amber-700">
      <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
      Pending - Menunggu pembayaran
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700">
      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
      Lunas - Sudah bayar
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-100 text-blue-700">
      <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
      Diproses - Sedang dikemas
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-purple-100 text-purple-700">
      <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
      Dikirim - Dalam pengiriman
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700">
      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
      Selesai - Pesanan selesai
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-100 text-red-700">
      <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
      Batal - Pesanan dibatalkan
    </span>
  </div>
</div>
@endsection
