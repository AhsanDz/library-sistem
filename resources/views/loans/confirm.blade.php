<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        {{-- Success Header --}}
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-100 mb-6">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl font-semibold tracking-tight text-stone-900">
                Peminjaman Dikonfirmasi
            </h1>
            <p class="mt-4 text-stone-600 max-w-xl mx-auto leading-relaxed">
                Peminjaman buku Anda telah dikonfirmasi. Silakan ambil buku di meja layanan sirkulasi perpustakaan dengan menunjukkan ID peminjaman di bawah ini.
            </p>
        </div>

        {{-- Loan Card --}}
        <div class="mt-10 rounded-2xl border border-stone-200 bg-white overflow-hidden">
            <div class="bg-gradient-to-r from-teal-50 to-emerald-50 border-b border-stone-200 px-6 py-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-stone-500 uppercase tracking-wide">ID Peminjaman</p>
                    <p class="font-display text-2xl font-bold text-stone-900 mt-0.5">#PNJ-{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="px-3 py-1.5 rounded-full bg-emerald-600 text-white text-xs font-semibold uppercase tracking-wide">
                    {{ $loan->status }}
                </span>
            </div>

            {{-- Loan Info Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-stone-100 border-b border-stone-100">
                <div class="p-5">
                    <p class="text-xs text-stone-500 uppercase tracking-wide">Peminjam</p>
                    <p class="mt-1 text-sm font-semibold text-stone-900">{{ $loan->user->name }}</p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-stone-500 uppercase tracking-wide">Tanggal Pinjam</p>
                    <p class="mt-1 text-sm font-semibold text-stone-900">{{ $loan->tanggal_pinjam->format('d M Y') }}</p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-stone-500 uppercase tracking-wide">Tenggat Waktu</p>
                    <p class="mt-1 text-sm font-semibold text-stone-900">
                        @php
                            $minLama = $loan->details->min('lama_pinjam');
                            $maxLama = $loan->details->max('lama_pinjam');
                        @endphp
                        @if($minLama === $maxLama)
                            {{ $loan->tanggal_pinjam->copy()->addDays($maxLama)->format('d M Y') }}
                        @else
                            {{ $loan->tanggal_pinjam->copy()->addDays($minLama)->format('d M Y') }} - {{ $loan->tanggal_pinjam->copy()->addDays($maxLama)->format('d M Y') }}
                        @endif
                    </p>
                </div>
                <div class="p-5">
                    <p class="text-xs text-stone-500 uppercase tracking-wide">Jumlah Buku</p>
                    <p class="mt-1 text-sm font-semibold text-stone-900">{{ $loan->jumlah_buku }} buku</p>
                </div>
            </div>

            {{-- Book List --}}
            <div class="p-6">
                <h2 class="font-display text-lg font-semibold text-stone-900 mb-4">Daftar Buku Dipinjam</h2>
                <ul class="space-y-2">
                    @foreach ($loan->details as $detail)
                        <li class="flex items-center gap-4 p-3 rounded-xl bg-stone-50">
                            <div class="w-10 h-14 flex-shrink-0 rounded bg-white border border-stone-200 flex items-center justify-center">
                                <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-stone-900 truncate">{{ $detail->book->judul }}</p>
                                <p class="text-xs text-stone-500">{{ $detail->book->penulis }} · Lokasi: {{ $detail->book->lokasi_rak }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-primary-soft text-teal-800 text-xs font-bold">
                                {{ $detail->lama_pinjam }} hari
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Important note --}}
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 flex gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="text-sm text-amber-900">
                <p class="font-semibold mb-1">Penting</p>
                <p>Pastikan untuk mengembalikan buku sebelum tenggat waktu untuk menghindari denda keterlambatan. Tunjukkan ID peminjaman saat mengambil buku di meja layanan.</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}"
               class="px-6 py-3 rounded-xl border border-stone-200 bg-white text-sm font-semibold text-stone-700 hover:bg-stone-50 transition text-center">
                Kembali ke Beranda
            </a>
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition">
                Pinjam Buku Lainnya
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</x-app-layout>
