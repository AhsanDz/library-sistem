<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        {{-- Page Header --}}
        <header class="text-center max-w-2xl mx-auto mb-10">
            <h1 class="font-display text-4xl sm:text-5xl font-semibold tracking-tight text-stone-900">
                Cari Koleksi Buku
            </h1>
            <p class="mt-3 text-stone-600">
                Temukan buku yang Anda butuhkan berdasarkan judul, penulis, atau ISBN.
            </p>
        </header>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('books.index') }}" class="max-w-2xl mx-auto mb-12">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ $query }}"
                           placeholder="Masukkan kata kunci pencarian..."
                           class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-stone-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition text-stone-900 placeholder:text-stone-400">
                </div>
                <button type="submit"
                        class="px-8 py-3.5 rounded-xl bg-primary hover:bg-primary-hover text-white font-semibold text-sm transition shadow-md shadow-teal-900/10">
                    Cari
                </button>
            </div>
        </form>

        @if ($query !== '')
            <div class="mb-6 flex items-center justify-between">
                <p class="text-sm text-stone-600">
                    Hasil pencarian untuk <span class="font-semibold text-stone-900">"{{ $query }}"</span>
                    <span class="text-stone-400">·</span>
                    <span class="font-medium">{{ $totalResults }} buku ditemukan</span>
                </p>
                @if ($totalResults > 0)
                    <a href="{{ route('books.index') }}" class="text-sm text-stone-500 hover:text-stone-900">
                        Reset pencarian
                    </a>
                @endif
            </div>
        @endif

        @if ($books->count() > 0)
            {{-- Results Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($books as $book)
                    <article class="group rounded-2xl border border-stone-200 bg-white overflow-hidden hover:border-teal-300 hover:shadow-lg hover:shadow-teal-900/5 transition flex flex-col">
                        {{-- Cover --}}
                        <a href="{{ route('books.show', $book->id) }}" class="relative aspect-[3/4] bg-gradient-to-br from-stone-100 to-stone-200 flex items-center justify-center overflow-hidden block">
                            @if ($book->cover_url)
                                <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-12 h-12 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            @endif

                            {{-- Status badge --}}
                            <span class="absolute top-2 right-2 px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide
                                @if ($book->status_ketersediaan === 'tersedia') bg-emerald-100 text-emerald-800
                                @elseif ($book->status_ketersediaan === 'dipinjam') bg-stone-100 text-stone-700
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $book->status_label }}
                            </span>
                        </a>

                        {{-- Info --}}
                        <div class="p-4 flex-1 flex flex-col">
                            <a href="{{ route('books.show', $book->id) }}" class="hover:text-primary transition-colors">
                                <h3 class="font-display font-semibold text-stone-900 hover:text-primary leading-snug line-clamp-2 mb-1">
                                    {{ $book->judul }}
                                </h3>
                            </a>
                            <p class="text-xs text-stone-500 mb-3 line-clamp-1">{{ $book->penulis }}</p>

                            <div class="mt-auto flex items-center justify-between pt-3 border-t border-stone-100">
                                <span class="text-[10px] text-stone-400 font-mono">{{ $book->isbn ?? 'No ISBN' }}</span>
                                @auth
                                    @if ($book->status_ketersediaan === 'tersedia' && $book->stok_tersedia > 0)
                                        <a href="{{ route('loans.create', ['q' => $book->judul]) }}"
                                           class="text-xs font-semibold text-primary hover:text-teal-800">
                                            Pinjam →
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $books->links() }}
            </div>
        @else
            {{-- Empty state (FR-03) --}}
            <div class="max-w-md mx-auto text-center py-16">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-stone-100 mb-4">
                    <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-display text-xl font-semibold text-stone-900 mb-2">
                    @if ($query !== '')
                        Maaf, buku yang Anda cari tidak ditemukan
                    @else
                        Belum ada koleksi buku
                    @endif
                </h3>
                <p class="text-sm text-stone-600 mb-6">
                    @if ($query !== '')
                        Coba gunakan kata kunci lain, periksa ejaan Anda, atau cari menggunakan kriteria yang lebih umum.
                    @else
                        Silakan hubungi pustakawan untuk informasi lebih lanjut.
                    @endif
                </p>
                @if ($query !== '')
                    <a href="{{ route('books.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-stone-200 bg-white text-sm font-semibold text-stone-700 hover:bg-stone-50 transition">
                        Kembali ke Semua Koleksi
                    </a>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
