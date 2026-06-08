<x-app-layout>
    <main class="flex-grow w-full max-w-container_max_width mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col gap-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-stone-600 font-body-sm text-sm">
            <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a class="hover:text-primary transition-colors" href="{{ route('books.index') }}">Cari Buku</a>
            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-stone-900 font-semibold">Detail Buku</span>
        </nav>

        <!-- Main Content Card -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden flex flex-col md:flex-row">
            <!-- Left Column: Image & Actions (40%) -->
            <div class="w-full md:w-2/5 p-8 flex flex-col items-center border-b md:border-b-0 md:border-r border-stone-200 bg-stone-50/50">
                <div class="w-[200px] h-[280px] bg-stone-100 rounded-lg shadow-md mb-6 relative overflow-hidden group flex items-center justify-center border border-stone-200">
                    @if ($book->cover_url)
                        <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-16 h-16 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    @endif
                </div>

                <div class="px-4 py-2 rounded-full font-semibold text-sm flex items-center gap-2 mb-6 
                    @if ($book->status_ketersediaan === 'tersedia') bg-emerald-100 text-emerald-800
                    @elseif ($book->status_ketersediaan === 'dipinjam') bg-stone-200 text-stone-700
                    @else bg-red-100 text-red-800
                    @endif">
                    @if ($book->status_ketersediaan === 'tersedia')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                    {{ $book->status_label }} ({{ $book->stok_tersedia }} Eksemplar)
                </div>

                @auth
                    @if ($book->status_ketersediaan === 'tersedia' && $book->stok_tersedia > 0)
                        <!-- Inline Loan Form -->
                        <form action="{{ route('loans.addToCart') }}" method="POST" class="w-full pt-6 border-t border-stone-200 flex flex-col gap-4">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <div class="font-semibold text-stone-900">Form Peminjaman Sementara</div>
                            
                            <div>
                                <label class="block text-sm text-stone-600 mb-1" for="durasi">Durasi Peminjaman (Hari)</label>
                                <input class="w-full border border-stone-300 rounded-lg px-3 py-2 text-stone-900 bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-base" id="durasi" name="lama_pinjam" max="3" min="1" type="number" value="3" required />
                                <p class="text-xs text-stone-500 mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Durasi maksimal adalah 3 hari
                                </p>
                                @error('lama_pinjam')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex gap-2 mt-2">
                                <button type="submit" class="w-full bg-primary text-white font-semibold py-2.5 rounded-lg hover:bg-primary-hover transition-colors shadow-sm text-sm">Tambahkan ke Keranjang</button>
                            </div>
                        </form>
                    @else
                        <div class="w-full pt-6 border-t border-stone-200 text-center">
                            <p class="text-sm text-stone-500">Buku sedang tidak tersedia untuk dipinjam saat ini.</p>
                        </div>
                    @endif
                @else
                    <div class="w-full pt-6 border-t border-stone-200 flex flex-col gap-3">
                        <p class="text-sm text-stone-600 text-center mb-2">Silakan login untuk meminjam buku ini.</p>
                        <a href="{{ route('login') }}" class="w-full bg-primary text-white font-semibold py-2.5 px-4 rounded-lg hover:bg-primary-hover transition-colors flex items-center justify-center text-sm shadow-sm">
                            Login
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Right Column: Details (60%) -->
            <div class="w-full md:w-3/5 p-8 flex flex-col">
                <div class="mb-6">
                    <h1 class="font-display text-3xl font-semibold text-stone-900 mb-2">{{ $book->judul }}</h1>
                    <div class="text-lg font-medium text-primary flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $book->penulis }}
                    </div>
                </div>

                <div class="h-px bg-stone-200 w-full mb-6"></div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Penerbit</span>
                        <span class="text-base text-stone-900">{{ $book->penerbit }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Tahun Terbit</span>
                        <span class="text-base text-stone-900">{{ $book->tahun_terbit }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">ISBN</span>
                        <span class="text-base text-stone-900 font-mono">{{ $book->isbn ?? '-' }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Kategori</span>
                        <span class="text-base text-stone-900">Informatika</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Bahasa</span>
                        <span class="text-base text-stone-900">Indonesia</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Jumlah Halaman</span>
                        <span class="text-base text-stone-900">524 halaman</span>
                    </div>
                    
                    <div class="flex flex-col gap-1 md:col-span-2 bg-stone-50 p-4 rounded-lg border border-stone-200 mt-2">
                        <span class="text-xs text-stone-500 uppercase tracking-wider font-semibold">Lokasi Rak</span>
                        <span class="text-lg font-semibold text-stone-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            {{ $book->lokasi_rak }}
                        </span>
                    </div>
                </div>

                <div class="h-px bg-stone-200 w-full mb-6"></div>

                <!-- Description -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-stone-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Deskripsi
                    </h3>
                    <p class="text-sm text-stone-600 leading-relaxed text-justify">
                        {{ $book->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                    </p>
                </div>

                <!-- Ketersediaan Table -->
                <div>
                    <h3 class="text-lg font-semibold text-stone-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Status Ketersediaan
                    </h3>
                    <div class="overflow-x-auto rounded-lg border border-stone-200">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-stone-50 border-b border-stone-200">
                                    <th class="py-3 px-4 text-sm font-semibold text-stone-900">ID Eksemplar</th>
                                    <th class="py-3 px-4 text-sm font-semibold text-stone-900">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-stone-900">
                                @for ($i = 1; $i <= $book->stok; $i++)
                                    @php
                                        $isTersedia = $i <= $book->stok_tersedia;
                                    @endphp
                                    <tr class="border-b border-stone-200 hover:bg-stone-50 transition-colors {{ !$isTersedia ? 'opacity-70' : '' }}">
                                        <td class="py-3 px-4">Eks {{ $i }}</td>
                                        <td class="py-3 px-4">
                                            @if ($isTersedia)
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-medium border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-stone-100 text-stone-600 px-2.5 py-1 rounded-full text-xs font-medium border border-stone-200">
                                                    <svg class="w-3 h-3 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Dipinjam
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
