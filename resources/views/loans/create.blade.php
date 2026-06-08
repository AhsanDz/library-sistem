<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Breadcrumb / Header --}}
        <div class="mb-6">
            <h1 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-stone-900">
                Form Peminjaman Buku
            </h1>
            <p class="mt-2 text-stone-600">Cari buku, atur durasi peminjaman, lalu tambahkan ke daftar untuk dikonfirmasi.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Left: Search + Results --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-7">
                    <h2 class="font-display text-xl font-semibold text-stone-900 mb-1">Cari Buku untuk Dipinjam</h2>
                    <p class="text-sm text-stone-500 mb-5">Masukkan judul, penulis, atau nomor ISBN.</p>

                    <form method="GET" action="{{ route('loans.create') }}" class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="q" value="{{ $query }}"
                               placeholder="Ketik judul atau penulis..."
                               class="w-full pl-12 pr-12 py-3 rounded-xl border border-stone-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        @if($query !== '')
                            <a href="{{ route('loans.create') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 p-1 transition" title="Bersihkan pencarian">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                        @endif
                    </form>

                    @if ($query !== '')
                        <div class="mt-5 space-y-2">
                            @forelse ($searchResults as $book)
                                <div class="group flex items-center gap-4 p-3 rounded-xl border border-stone-200 hover:border-teal-300 hover:bg-teal-50/30 transition"
                                     x-data="{ open: false, lama: 1 }">
                                    <div class="w-12 h-16 flex-shrink-0 rounded-md bg-stone-100 flex items-center justify-center overflow-hidden">
                                        @if ($book->cover_url)
                                            <img src="{{ $book->cover_url }}" class="w-full h-full object-cover" alt="">
                                        @else
                                            <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-stone-900 truncate">{{ $book->judul }}</h3>
                                        <p class="text-xs text-stone-500 truncate">{{ $book->penulis }} · {{ $book->lokasi_rak }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wide bg-emerald-100 text-emerald-800">
                                            Tersedia ({{ $book->stok_tersedia }} eks.)
                                        </span>
                                    </div>

                                    <button @click="open = !open"
                                            class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-primary-hover transition">
                                        Pilih
                                    </button>

                                    {{-- Inline form to add to cart --}}
                                    <form method="POST" action="{{ route('loans.addToCart') }}"
                                          x-show="open" x-transition style="display:none;"
                                          class="absolute right-0 mt-32 bg-white border border-stone-200 rounded-xl shadow-lg p-4 z-10 w-72">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <label class="block text-xs font-semibold text-stone-700 mb-1">Lama Pinjam (hari)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="lama_pinjam" x-model="lama" min="1" max="{{ $maxLamaPinjam }}"
                                                   class="w-20 px-3 py-2 rounded-lg border border-stone-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                                            <span class="text-xs text-stone-500">Maks. {{ $maxLamaPinjam }} hari</span>
                                        </div>
                                        <button type="submit"
                                                class="mt-3 w-full px-3 py-2 rounded-lg bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition">
                                            Tambah ke Daftar
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="text-center py-8 text-sm text-stone-500">
                                    Tidak ada buku tersedia dengan kata kunci tersebut.
                                </div>
                            @endforelse
                        </div>
                    @else
                        <div class="mt-8">
                            <h3 class="text-sm font-semibold text-stone-900 mb-3">Daftar Buku Tersedia</h3>
                            <ul class="divide-y divide-stone-100 border border-stone-200 rounded-xl overflow-hidden">
                                @forelse ($allBooks as $index => $book)
                                    <li class="group flex flex-col p-3.5 hover:bg-teal-50/30 transition cursor-pointer border-b border-stone-100 last:border-0"
                                        x-data="{ open: false, lama: 1 }"
                                        :class="open ? 'bg-teal-50/50 border-teal-200' : ''">
                                        <div class="flex items-center justify-between w-full" @click="open = !open">
                                            <div class="flex items-center gap-3 truncate">
                                                <span class="text-stone-400 font-mono w-6 flex-shrink-0 text-right">{{ $index + $allBooks->firstItem() }}.</span>
                                                <div class="truncate">
                                                    <span class="font-semibold text-stone-900">{{ $book->judul }}</span>
                                                    <span class="text-stone-500"> — {{ $book->penulis }}</span>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 ml-2 flex-shrink-0">
                                                <span class="text-[10px] font-semibold uppercase tracking-wide px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">
                                                    Tersedia
                                                </span>
                                                <button class="hidden group-hover:block px-3 py-1 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-primary-hover transition" x-show="!open">Pilih</button>
                                            </div>
                                        </div>
                                        {{-- Inline form --}}
                                        <div x-show="open" x-transition style="display:none;" class="mt-3 pt-3 border-t border-stone-100 w-full" @click.stop>
                                            <form method="POST" action="{{ route('loans.addToCart') }}" class="flex items-end gap-3 justify-end">
                                                @csrf
                                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                                <div>
                                                    <label class="block text-xs font-semibold text-stone-700 mb-1">Lama Pinjam</label>
                                                    <div class="flex items-center gap-2">
                                                        <input type="number" name="lama_pinjam" x-model="lama" min="1" max="{{ $maxLamaPinjam }}" class="w-16 px-2 py-1 rounded-lg border border-stone-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none text-sm">
                                                        <span class="text-xs text-stone-500">hari</span>
                                                    </div>
                                                </div>
                                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition">Tambah</button>
                                            </form>
                                        </div>
                                    </li>
                                @empty
                                    <li class="p-4 text-center text-sm text-stone-500">
                                        Tidak ada buku di database.
                                    </li>
                                @endforelse
                            </ul>
                            
                            <div class="mt-5">
                                {{ $allBooks->links() }}
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <ul class="text-sm text-red-800 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>· {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Right: Cart Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="rounded-2xl border border-stone-200 bg-white p-6 lg:sticky lg:top-24">
                    <div class="flex items-center justify-between mb-1">
                        <h2 class="font-display text-xl font-semibold text-stone-900">Daftar Peminjaman</h2>
                        <span class="px-2.5 py-1 rounded-full bg-primary-soft text-teal-800 text-xs font-bold">
                            {{ count($cart) }} / {{ $maxJumlahBuku }}
                        </span>
                    </div>
                    <p class="text-xs text-stone-500 mb-5">Maksimal {{ $maxJumlahBuku }} buku, durasi maksimal {{ $maxLamaPinjam }} hari per buku.</p>

                    @if ($cartBooks->isEmpty())
                        <div class="text-center py-10 text-sm text-stone-400 border-2 border-dashed border-stone-200 rounded-xl">
                            <svg class="w-8 h-8 mx-auto mb-2 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Belum ada buku.<br>Tambahkan dari pencarian.
                        </div>
                    @else
                        <ul class="space-y-3">
                            @foreach ($cartBooks as $item)
                                <li class="flex items-start gap-3 p-3 rounded-xl bg-stone-50">
                                    <div class="w-9 h-12 flex-shrink-0 rounded-md bg-stone-200 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-stone-900 truncate">{{ $item['book']->judul }}</h4>
                                        <p class="text-xs text-stone-500 truncate">{{ $item['book']->penulis }}</p>
                                        <p class="text-xs text-primary font-semibold mt-1">{{ $item['lama_pinjam'] }} hari</p>
                                    </div>
                                    <form method="POST" action="{{ route('loans.removeFromCart', $item['book']->id) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-stone-400 hover:text-red-600 transition p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22" />
                                            </svg>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('loans.cart') }}"
                           class="block mt-5 w-full px-4 py-3 rounded-xl bg-primary hover:bg-primary-hover text-white text-center text-sm font-semibold transition">
                            Tinjau & Konfirmasi
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
