@extends('admin.layouts.layout')
@section('title', 'Profil Admin')
@section('page-title', 'Profil Admin')
@section('page-subtitle', 'Kelola informasi akun Anda')

@section('content')
<div class="max-w-2xl space-y-6">
    
    <!-- Profile Info -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="font-bold text-lg mb-6 pb-4 border-b" style="color: var(--nadl-text); border-color: var(--nadl-border)">Informasi Profil</h3>
        
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PATCH')
            
            <!-- Avatar -->
            <div class="flex items-center gap-6">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#c9a962] to-[#a88b45] flex items-center justify-center overflow-hidden">
                    @if($user->avatar ?? false)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                    <span class="text-3xl font-bold text-black">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                    <button type="button" onclick="document.getElementById('avatar-input').click()" 
                            class="px-4 py-2 rounded-lg border transition hover:border-[#c9a962] hover:text-[#c9a962]"
                            style="border-color: var(--nadl-border); color: var(--nadl-text)">
                        Ganti Avatar
                    </button>
                    <p class="text-xs mt-2" style="color: var(--nadl-text-dim)">JPG, PNG max 2MB</p>
                </div>
            </div>
            
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <button type="submit" class="btn-primary px-8 py-3 rounded-xl">Simpan Perubahan</button>
        </form>
    </div>
    
    <!-- Change Password -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="font-bold text-lg mb-6 pb-4 border-b" style="color: var(--nadl-text); border-color: var(--nadl-border)">Ubah Password</h3>
        
        <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-6">
            @csrf @method('PATCH')
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Password Saat Ini</label>
                <input type="password" name="current_password" required
                       class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                @error('current_password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Password Baru</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
                @error('password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--nadl-text)">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border transition focus:ring-2 focus:ring-[#c9a962]/50 focus:border-[#c9a962]"
                       style="background: var(--nadl-surface-2); border-color: var(--nadl-border); color: var(--nadl-text)">
            </div>
            
            <button type="submit" class="btn-primary px-8 py-3 rounded-xl">Ubah Password</button>
        </form>
    </div>
    
</div>
@endsection
