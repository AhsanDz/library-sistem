<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight text-stone-900">Daftar Peminjaman</h1>
                <p class="mt-2 text-stone-600">Tinjau daftar buku yang telah Anda pilih sebelum mengkonfirmasi peminjaman.</p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-soft text-teal-800 text-sm font-semibold">
                Total Buku: {{ count($cart) }} / {{ $maxJumlahBuku }}
            </span>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white overflow-hidden">
            {{-- Desktop table --}}
            <table class="w-full hidden md:table">
                <thead class="bg-stone-50 border-b border-stone-200">
                    <tr>
                        <th class="text-left text-xs font-semibold text-stone-500 uppercase tracking-wide px-6 py-3.5">Judul Buku</th>
                        <th class="text-left text-xs font-semibold text-stone-500 uppercase tracking-wide px-6 py-3.5">Penulis</th>
                        <th class="text-left text-xs font-semibold text-stone-500 uppercase tracking-wide px-6 py-3.5">Durasi</th>
                        <th class="text-right text-xs font-semibold text-stone-500 uppercase tracking-wide px-6 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($cartBooks as $item)
                        <tr class="hover:bg-stone-50/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-14 flex-shrink-0 rounded bg-stone-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $item['book']->judul }}</p>
                                        <p class="text-xs text-stone-500 font-mono">{{ $item['book']->isbn }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-700">{{ $item['book']->penulis }}</td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('loans.updateCart', $item['book']->id) }}" class="inline-flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="lama_pinjam" onchange="this.form.submit()"
                                            class="px-3 pr-8 py-1.5 rounded-lg border border-stone-200 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none">
                                        @for ($i = 1; $i <= $maxLamaPinjam; $i++)
                                            <option value="{{ $i }}" {{ $item['lama_pinjam'] == $i ? 'selected' : '' }}>
                                                {{ $i }} Hari
                                            </option>
                                        @endfor
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('loans.removeFromCart', $item['book']->id) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-stone-400 hover:text-red-600 transition p-2 rounded-lg hover:bg-red-50">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Mobile cards --}}
            <div class="md:hidden divide-y divide-stone-100">
                @foreach ($cartBooks as $item)
                    <div class="p-4 flex items-start gap-3">
                        <div class="w-12 h-16 flex-shrink-0 rounded bg-stone-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-stone-900 leading-tight">{{ $item['book']->judul }}</h3>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $item['book']->penulis }}</p>
                            <form method="POST" action="{{ route('loans.updateCart', $item['book']->id) }}" class="mt-2">
                                @csrf @method('PATCH')
                                <select name="lama_pinjam" onchange="this.form.submit()"
                                        class="px-3 pr-8 py-1.5 rounded-lg border border-stone-200 text-sm">
                                    @for ($i = 1; $i <= $maxLamaPinjam; $i++)
                                        <option value="{{ $i }}" {{ $item['lama_pinjam'] == $i ? 'selected' : '' }}>{{ $i }} Hari</option>
                                    @endfor
                                </select>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('loans.removeFromCart', $item['book']->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-stone-400 hover:text-red-600 p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="bg-stone-50 border-t border-stone-200 px-6 py-4 flex items-center justify-between">
                <p class="text-xs text-stone-500">Maksimal {{ $maxJumlahBuku }} buku per transaksi.</p>
                <p class="text-sm font-semibold text-stone-900">Total Buku: {{ $totalBuku }} / {{ $maxJumlahBuku }}</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-end">
            <a href="{{ route('loans.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl border border-stone-200 bg-white text-sm font-semibold text-stone-700 hover:bg-stone-50 transition text-center">
                <span class="text-xl leading-none mb-0.5">+</span> Tambah Buku
            </a>
            <form method="POST" action="{{ route('loans.store') }}">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition shadow-md shadow-teal-900/10">
                    Konfirmasi Peminjaman
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
