<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        {{-- Hero Section --}}
        <section class="relative rounded-3xl overflow-hidden border border-stone-200 bg-gradient-to-br from-teal-50 via-white to-amber-50/50 p-8 sm:p-12 lg:p-16">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-teal-200/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-amber-200/20 rounded-full blur-3xl"></div>

            <div class="relative max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/80 border border-stone-200 text-xs font-medium text-stone-600 mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Layanan Perpustakaan Online
                </div>

                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight text-stone-900 leading-[1.1]">
                    Selamat Datang
                    <span class="text-primary italic flex items-start gap-2 sm:gap-3 mt-1 sm:mt-2">
                        <span class="text-lg sm:text-xl lg:text-2xl text-stone-400 not-italic font-medium mt-1 sm:mt-2">di</span>
                        <span>Sistem Peminjaman Buku</span>
                    </span>
                </h1>

                <p class="mt-6 text-lg text-stone-600 max-w-2xl leading-relaxed">
                    Akses koleksi perpustakaan dengan mudah. Cari buku favorit Anda dan ajukan peminjaman secara langsung melalui sistem ini, tanpa antre di loket layanan.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('books.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-stone-900 text-white text-sm font-semibold hover:bg-stone-800 transition shadow-lg shadow-stone-900/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Mulai Mencari Buku
                    </a>
                    @auth
                        <a href="{{ route('loans.create') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white border border-stone-200 text-stone-700 text-sm font-semibold hover:bg-stone-50 transition">
                            Ajukan Peminjaman
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white border border-stone-200 text-stone-700 text-sm font-semibold hover:bg-stone-50 transition">
                            Daftar Akun Anggota
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @endauth
                </div>

                {{-- Stats --}}
                <div class="mt-12 grid grid-cols-3 gap-6 max-w-md">
                    <div>
                        <div class="font-display text-3xl sm:text-4xl font-semibold text-stone-900">{{ $stats['total_buku'] ?? 0 }}</div>
                        <div class="text-xs text-stone-500 mt-1 uppercase tracking-wide">Judul Buku</div>
                    </div>
                    <div>
                        <div class="font-display text-3xl sm:text-4xl font-semibold text-stone-900">{{ $stats['buku_tersedia'] ?? 0 }}</div>
                        <div class="text-xs text-stone-500 mt-1 uppercase tracking-wide">Tersedia</div>
                    </div>
                    <div>
                        <div class="font-display text-3xl sm:text-4xl font-semibold text-stone-900">3<span class="text-base text-stone-400">hari</span></div>
                        <div class="text-xs text-stone-500 mt-1 uppercase tracking-wide">Maks. Pinjam</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Feature Cards --}}
        <section class="mt-12 grid md:grid-cols-2 gap-6">
            <div class="group relative rounded-2xl border border-stone-200 bg-white p-8 hover:border-teal-300 hover:shadow-lg hover:shadow-teal-900/5 transition">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-primary-soft text-primary mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h2 class="font-display text-2xl font-semibold text-stone-900 mb-2">Cari Buku</h2>
                <p class="text-sm text-stone-600 leading-relaxed mb-6">
                    Jelajahi ribuan koleksi buku perpustakaan. Gunakan fitur pencarian untuk menemukan referensi, novel, atau materi studi yang Anda butuhkan.
                </p>
                <a href="{{ route('books.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:gap-2.5 transition-all">
                    Mulai Mencari
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <div class="group relative rounded-2xl border border-stone-200 bg-white p-8 hover:border-teal-300 hover:shadow-lg hover:shadow-teal-900/5 transition">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-100 text-amber-700 mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="font-display text-2xl font-semibold text-stone-900 mb-2">Pinjam Buku</h2>
                <p class="text-sm text-stone-600 leading-relaxed mb-6">
                    Sudah menemukan buku yang dicari? Segera ajukan peminjaman secara online dan ambil buku Anda di meja layanan sirkulasi perpustakaan.
                </p>
                @auth
                    <a href="{{ route('loans.create') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:gap-2.5 transition-all">
                        Ajukan Peminjaman
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:gap-2.5 transition-all">
                        Login untuk Meminjam
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                @endauth
            </div>
        </section>
    </div>
</x-app-layout>
