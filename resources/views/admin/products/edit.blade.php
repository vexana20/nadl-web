@extends('admin.layouts.layout')
@section('title', 'Edit Produk')

@section('content')
<div class="space-y-6">
    <div class="flex items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight" style="color: var(--nadl-ink);">
                Edit Produk
            </h1>
            <p class="text-sm" style="color: var(--nadl-muted);">
                Ubah data produk: <span class="font-semibold">{{ $product->name }}</span>
            </p>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])
    </form>
</div>
@endsection
