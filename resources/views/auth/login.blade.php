<x-guest-layout>
    <div class="bg-white rounded-2xl border border-stone-200 p-8 shadow-xl shadow-stone-900/5">
        <div class="text-center mb-7">
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-stone-900 leading-tight">
                Sistem Peminjaman Buku Perpustakaan
            </h1>
            <p class="text-sm text-stone-500 mt-2">Masuk untuk mengelola pinjaman Anda</p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@email.com"
                       class="w-full px-4 py-2.5 rounded-lg border border-stone-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-lg border border-stone-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember + Forgot --}}
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-primary focus:ring-primary/30">
                    <span class="text-stone-600">Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-primary hover:text-primary-hover font-medium">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit"
                    class="w-full px-4 py-3 rounded-lg bg-primary hover:bg-primary-hover text-white font-semibold text-sm transition shadow-md shadow-teal-900/10 mt-2">
                Login
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-stone-100 text-center text-sm text-stone-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-primary hover:text-primary-hover font-semibold">Daftar di sini</a>
        </div>
    </div>
</x-guest-layout>
