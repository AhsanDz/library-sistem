<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-stone-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Left: Brand + Nav Links --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-stone-900">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </span>
                    <span class="font-display font-semibold text-base sm:text-lg tracking-tight">Sistem Peminjaman Buku</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 text-sm font-medium rounded-md transition {{ request()->routeIs('home') ? 'text-stone-900 bg-stone-100' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                        Beranda
                    </a>
                    <a href="{{ route('books.index') }}"
                       class="px-3 py-2 text-sm font-medium rounded-md transition {{ request()->routeIs('books.*') ? 'text-stone-900 bg-stone-100' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                        Cari Buku
                    </a>
                    @auth
                        <a href="{{ route('loans.create') }}"
                           class="px-3 py-2 text-sm font-medium rounded-md transition {{ request()->routeIs('loans.*') && !request()->routeIs('loans.history') ? 'text-stone-900 bg-stone-100' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Pinjam Buku
                        </a>
                        <a href="{{ route('loans.history') }}"
                           class="px-3 py-2 text-sm font-medium rounded-md transition {{ request()->routeIs('loans.history') ? 'text-stone-900 bg-stone-100' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Riwayat Pinjam
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Right: Auth Section --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Cart Indicator --}}
                    @php $cartCount = count(session('loan_cart', [])); @endphp
                    @if ($cartCount > 0)
                        <a href="{{ route('loans.cart') }}"
                           class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-soft text-teal-800 text-sm font-medium hover:bg-teal-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            {{ $cartCount }} Buku
                        </a>
                    @endif

                    <div x-data="{ profileOpen: false }" class="relative">
                        <button @click="profileOpen = !profileOpen"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-full hover:bg-stone-100 transition">
                            <span class="w-8 h-8 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 text-white flex items-center justify-center text-sm font-semibold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline text-sm font-medium text-stone-700">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="profileOpen"
                             @click.outside="profileOpen = false"
                             x-transition
                             class="absolute right-0 mt-2 w-56 rounded-lg bg-white border border-stone-200 shadow-lg py-2 z-50"
                             style="display: none;">
                            <div class="px-4 py-2 border-b border-stone-100">
                                <p class="text-sm font-medium text-stone-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-stone-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-stone-900 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-primary hover:bg-primary-hover text-white rounded-md transition shadow-sm">
                        Daftar
                    </a>
                @endauth

                {{-- Mobile menu button --}}
                <button @click="open = !open" class="md:hidden p-2 rounded-md text-stone-600 hover:bg-stone-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-transition class="md:hidden border-t border-stone-200 bg-white" style="display: none;">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-stone-700 hover:bg-stone-50">Beranda</a>
            <a href="{{ route('books.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-stone-700 hover:bg-stone-50">Cari Buku</a>
            @auth
                <a href="{{ route('loans.create') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-stone-700 hover:bg-stone-50">Pinjam Buku</a>
                <a href="{{ route('loans.history') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-stone-700 hover:bg-stone-50">Riwayat Pinjam</a>
            @endauth
        </div>
    </div>
</nav>
