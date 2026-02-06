@extends('admin.layouts.layout')
@section('title', 'Edit Kategori')

@section('content')
<div class="space-y-6">
    <div class="flex items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight" style="color: var(--nadl-ink);">
                Edit Kategori
            </h1>
            <p class="text-sm" style="color: var(--nadl-muted);">
                Ubah data kategori: <span class="font-semibold">{{ $category->name }}</span>
            </p>
        </div>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])
    </form>
</div>
@endsection
