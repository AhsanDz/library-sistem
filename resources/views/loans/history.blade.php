<x-app-layout>
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col gap-8" x-data="{ openModal: false, returnUrl: '' }">
        <!-- Header Section -->
        <header class="flex flex-col gap-2">
            <h1 class="font-display text-4xl font-semibold text-stone-900">Riwayat Peminjaman</h1>
            <p class="text-lg text-stone-600">Pantau status buku yang sedang atau telah Anda pinjam.</p>
        </header>

        <!-- Main Card Container -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden flex flex-col">
            <!-- Filter Tabs -->
            <div class="flex border-b border-stone-200 px-4 bg-stone-50 overflow-x-auto">
                <a href="{{ route('loans.history', ['status' => 'semua']) }}" class="whitespace-nowrap px-6 py-4 font-semibold text-sm {{ $status === 'semua' ? 'text-primary border-b-2 border-primary -mb-px' : 'text-stone-500 hover:text-stone-700 hover:bg-stone-100 transition-colors' }}">Semua</a>
                <a href="{{ route('loans.history', ['status' => 'dipinjam']) }}" class="whitespace-nowrap px-6 py-4 font-semibold text-sm {{ $status === 'dipinjam' ? 'text-primary border-b-2 border-primary -mb-px' : 'text-stone-500 hover:text-stone-700 hover:bg-stone-100 transition-colors' }}">Sedang Dipinjam</a>
                <a href="{{ route('loans.history', ['status' => 'selesai']) }}" class="whitespace-nowrap px-6 py-4 font-semibold text-sm {{ $status === 'selesai' ? 'text-primary border-b-2 border-primary -mb-px' : 'text-stone-500 hover:text-stone-700 hover:bg-stone-100 transition-colors' }}">Selesai</a>
            </div>

            <!-- Table Section -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-900 font-semibold text-sm bg-stone-50">
                            <th class="py-4 px-4 pl-6">No</th>
                            <th class="py-4 px-4">Cover</th>
                            <th class="py-4 px-4">Judul Buku</th>
                            <th class="py-4 px-4">Penulis</th>
                            <th class="py-4 px-4">Durasi</th>
                            <th class="py-4 px-4">Tanggal Pinjam</th>
                            <th class="py-4 px-4">Tanggal Kembali</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-4 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-stone-600 divide-y divide-stone-100">
                        @forelse ($history as $index => $detail)
                            <tr class="hover:bg-stone-50 transition-colors">
                                <td class="py-3 px-4 pl-6 font-medium text-stone-900">{{ $history->firstItem() + $index }}</td>
                                <td class="py-3 px-4">
                                    @if($detail->book->cover_url)
                                        <img src="{{ $detail->book->cover_url }}" alt="{{ $detail->book->judul }}" class="w-10 h-14 object-cover rounded border border-stone-200">
                                    @else
                                        <div class="w-10 h-14 bg-stone-100 rounded flex items-center justify-center border border-stone-200">
                                            <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-medium text-stone-900">{{ $detail->book->judul }}</td>
                                <td class="py-3 px-4">{{ $detail->book->penulis }}</td>
                                <td class="py-3 px-4">{{ $detail->lama_pinjam }} Hari</td>
                                <td class="py-3 px-4">{{ $detail->loan->tanggal_pinjam->format('d M Y') }}</td>
                                <td class="py-3 px-4">
                                    @if($detail->status === 'selesai' && $detail->tanggal_kembali)
                                        {{ $detail->tanggal_kembali->format('d M Y') }}
                                    @else
                                        <span class="text-stone-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($detail->status === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-stone-100 text-stone-800 text-xs font-bold">Selesai</span>
                                    @elseif($detail->status === 'terlambat')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-red-100 text-red-800 text-xs font-bold">Terlambat</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-primary-soft text-teal-800 text-xs font-bold">Dipinjam</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 pr-6 text-right">
                                    @if($detail->status !== 'selesai')
                                        <button @click="openModal = true; returnUrl = '{{ route('loans.returnBook', $detail->id) }}'" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 bg-white text-xs font-semibold text-stone-700 hover:bg-stone-50 transition">
                                            Kembalikan
                                        </button>
                                    @else
                                        <span class="text-stone-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-stone-500">
                                    Belum ada riwayat peminjaman buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary Footer -->
            <div class="border-t border-stone-200 p-4 bg-stone-50 flex flex-wrap gap-4 justify-between items-center text-xs font-medium text-stone-500">
                <div>Menampilkan {{ $history->firstItem() ?? 0 }} - {{ $history->lastItem() ?? 0 }} dari {{ $history->total() }} riwayat</div>
                <div class="flex gap-4">
                    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background-color: #a8a29e;"></span> Selesai</div>
                    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary" style="background-color: #0d9488;"></span> Dipinjam</div>
                    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background-color: #ef4444;"></span> Terlambat</div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if ($history->hasPages())
            <div class="mt-4">
                {{ $history->links() }}
            </div>
        @endif

        <!-- Return Confirmation Modal -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm" style="display: none;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            <div @click.outside="openModal = false" class="bg-white rounded-xl shadow-xl border border-stone-200 w-full max-w-md mx-4 overflow-hidden"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div class="p-6">
                    <h3 class="font-display text-lg font-semibold text-stone-900 mb-2">Konfirmasi Pengembalian</h3>
                    <p class="text-stone-600 text-sm">Apakah Anda yakin ingin mengembalikan buku ini sekarang? Tindakan ini akan menambah stok buku kembali di perpustakaan.</p>
                </div>
                <div class="bg-stone-50 px-6 py-4 border-t border-stone-100 flex justify-end gap-3">
                    <button @click="openModal = false" class="px-4 py-2 rounded-lg text-sm font-semibold text-stone-600 hover:bg-stone-200 transition">Batal</button>
                    <form :action="returnUrl" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-hover text-white text-sm font-semibold transition">Ya, Kembalikan</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
