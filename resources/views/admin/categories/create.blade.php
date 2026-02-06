@extends('admin.layouts.layout')
@section('title', 'Tambah Kategori')

@section('content')
<div class="space-y-6">
    <div class="flex items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight" style="color: var(--nadl-ink);">
                Tambah Kategori
            </h1>
            <p class="text-sm" style="color: var(--nadl-muted);">
                Buat kategori baru untuk produk NADL.
            </p>
        </div>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.categories._form')
    </form>
</div>
@endsection
