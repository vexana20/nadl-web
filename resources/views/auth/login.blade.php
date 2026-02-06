<x-guest-layout>
    <!-- Welcome Text -->
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-white">Welcome Back</h1>
        <p class="text-white/50 mt-2">Sign in to continue shopping</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm text-center">
            {{ session('status') }}
        </div>
    @endif

    <!-- Google Login Button -->
    <a href="{{ route('auth.google') }}" 
       class="btn-google w-full flex items-center justify-center gap-3 py-4 px-6 rounded-2xl text-white font-semibold mb-6">
        <svg class="w-5 h-5" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        Sign in with Google
    </a>

    <!-- Divider -->
    <div class="relative flex items-center justify-center mb-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-white/10"></div>
        </div>
        <span class="relative px-4 text-sm text-white/40 bg-[#0d0d0d]">or continue with email</span>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-white/70 mb-2">Email Address</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username"
                   placeholder="you@example.com"
                   class="auth-input w-full px-5 py-4 rounded-xl text-white">
            @error('email')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-medium text-white/70 mb-2">Password</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   required 
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="auth-input w-full px-5 py-4 rounded-xl text-white">
            @error('password')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mb-8">
            <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" 
                       type="checkbox" 
                       name="remember"
                       class="checkbox-custom">
                <span class="text-sm text-white/60">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" 
                   class="text-sm text-[#c9a962] hover:text-[#e8d5a3] transition">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button type="submit" 
                class="btn-primary w-full py-4 rounded-2xl text-black font-bold text-lg">
            Sign In
        </button>
    </form>

    <!-- Register Link -->
    <p class="text-center text-white/50 text-sm mt-8">
        Don't have an account? 
        <a href="{{ route('register') }}" class="text-[#c9a962] hover:text-[#e8d5a3] font-semibold transition">
            Create one
        </a>
    </p>
</x-guest-layout>
