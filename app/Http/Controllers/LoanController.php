<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Controller untuk Use Case US-02: Meminjam Buku.
 *
 * Memenuhi requirement:
 * - FR-05: Form peminjaman buku
 * - FR-06: Pilih buku & input lama peminjaman
 * - FR-07: Validasi maks 3 hari
 * - FR-08: Tambah > 1 buku
 * - FR-09: Hapus buku dari daftar
 * - FR-10: Batas maks 10 buku
 * - FR-11: Konfirmasi peminjaman
 * - FR-17: Proteksi halaman (middleware auth)
 *
 * Menggunakan session-based cart untuk menyimpan daftar buku
 * yang akan dipinjam sebelum konfirmasi akhir.
 */
class LoanController extends Controller
{
    private const MAX_LAMA_PINJAM = 3;
    private const MAX_JUMLAH_BUKU = 10;
    private const CART_SESSION_KEY = 'loan_cart';

    /**
     * Halaman form peminjaman: pencarian buku + form input lama pinjam.
     */
    public function create(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $searchResults = collect();
        if ($query !== '') {
            $searchResults = Book::available()
                ->where(function ($q) use ($query) {
                    $q->where('judul', 'like', "%{$query}%")
                      ->orWhere('penulis', 'like', "%{$query}%")
                      ->orWhere('isbn', 'like', "%{$query}%");
                })
                ->limit(10)
                ->get();
        }

        $cart = $this->getCart();
        $cartBooks = $this->expandCart($cart);

        $allBooks = Book::available()->paginate(10);

        return view('loans.create', [
            'query' => $query,
            'searchResults' => $searchResults,
            'allBooks' => $allBooks,
            'cart' => $cart,
            'cartBooks' => $cartBooks,
            'maxLamaPinjam' => self::MAX_LAMA_PINJAM,
            'maxJumlahBuku' => self::MAX_JUMLAH_BUKU,
        ]);
    }

    /**
     * Menambahkan buku ke keranjang peminjaman (session-based).
     */
    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'lama_pinjam' => ['required', 'integer', 'min:1', 'max:' . self::MAX_LAMA_PINJAM],
        ], [
            'lama_pinjam.max' => 'Durasi peminjaman maksimal ' . self::MAX_LAMA_PINJAM . ' hari.',
            'lama_pinjam.min' => 'Durasi peminjaman minimal 1 hari.',
        ]);

        $cart = $this->getCart();

        // FR-10: Validasi batas maksimal 10 buku.
        if (count($cart) >= self::MAX_JUMLAH_BUKU && !isset($cart[$validated['book_id']])) {
            return back()->with('error', 'Jumlah buku maksimal ' . self::MAX_JUMLAH_BUKU . ' per transaksi.');
        }

        $book = Book::available()->find($validated['book_id']);
        if (!$book) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        $cart[$validated['book_id']] = [
            'lama_pinjam' => (int) $validated['lama_pinjam'],
        ];

        $this->saveCart($cart);

        return back()->with('success', 'Buku "' . $book->judul . '" telah dipilih.');
    }

    /**
     * Menampilkan halaman daftar/keranjang peminjaman.
     */
    public function cart(): View|RedirectResponse
    {
        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('loans.create')
                ->with('info', 'Daftar peminjaman Anda masih kosong. Tambahkan buku terlebih dahulu.');
        }

        $cartBooks = $this->expandCart($cart);

        return view('loans.cart', [
            'cart' => $cart,
            'cartBooks' => $cartBooks,
            'totalBuku' => count($cart),
            'maxJumlahBuku' => self::MAX_JUMLAH_BUKU,
            'maxLamaPinjam' => self::MAX_LAMA_PINJAM,
        ]);
    }

    /**
     * Memperbarui lama pinjam untuk buku tertentu di keranjang.
     */
    public function updateCart(Request $request, int $bookId): RedirectResponse
    {
        $validated = $request->validate([
            'lama_pinjam' => ['required', 'integer', 'min:1', 'max:' . self::MAX_LAMA_PINJAM],
        ]);

        $cart = $this->getCart();
        if (isset($cart[$bookId])) {
            $cart[$bookId]['lama_pinjam'] = (int) $validated['lama_pinjam'];
            $this->saveCart($cart);
        }

        return back()->with('success', 'Durasi peminjaman diperbarui.');
    }

    /**
     * Menghapus buku dari keranjang peminjaman.
     */
    public function removeFromCart(int $bookId): RedirectResponse
    {
        $cart = $this->getCart();
        unset($cart[$bookId]);
        $this->saveCart($cart);

        return back()->with('success', 'Buku dihapus dari daftar peminjaman.');
    }

    /**
     * Menyimpan transaksi peminjaman ke database (konfirmasi akhir).
     *
     * FR-11: Setelah penyimpanan berhasil, tampilkan pesan konfirmasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('loans.create')
                ->with('error', 'Daftar peminjaman kosong.');
        }

        if (count($cart) > self::MAX_JUMLAH_BUKU) {
            return back()->with('error', 'Jumlah buku melebihi batas maksimal.');
        }

        try {
            DB::beginTransaction();

            $maxDurasi = (int) collect($cart)->max('lama_pinjam');

            $loan = Loan::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => now()->toDateString(),
                'tenggat_waktu' => now()->addDays($maxDurasi)->toDateString(),
                'jumlah_buku' => count($cart),
                'status' => 'dikonfirmasi',
            ]);

            foreach ($cart as $bookId => $data) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $bookId,
                    'lama_pinjam' => $data['lama_pinjam'],
                ]);

                // Kurangi stok tersedia
                $book = Book::find($bookId);
                if ($book && $book->stok_tersedia > 0) {
                    $book->decrement('stok_tersedia');
                    if ($book->stok_tersedia <= 0) {
                        $book->update(['status_ketersediaan' => 'dipinjam']);
                    }
                }
            }

            DB::commit();

            // Bersihkan keranjang
            session()->forget(self::CART_SESSION_KEY);

            return redirect()->route('loans.confirm', $loan->id)
                ->with('success', 'Peminjaman Buku Anda telah dikonfirmasi.');
        } catch (\Throwable $e) {
            DB::rollBack();
            // Untuk debugging saat development, ganti pesan di bawah dengan:
            // return back()->with('error', 'DEBUG: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')');
            return back()->with('error', 'Terjadi kesalahan saat memproses peminjaman. Silakan coba lagi.');
        }
    }

    /**
     * Halaman konfirmasi setelah peminjaman berhasil disimpan.
     */
    public function confirm(Loan $loan): View
    {
        // Pastikan user hanya bisa lihat peminjamannya sendiri
        abort_if($loan->user_id !== Auth::id(), 403);

        $loan->load('details.book');

        return view('loans.confirm', compact('loan'));
    }

    /**
     * Halaman riwayat peminjaman.
     */
    public function history(Request $request): View
    {
        $status = $request->query('status', 'semua');
        
        $query = LoanDetail::with(['book', 'loan'])
            ->whereHas('loan', function ($q) {
                $q->where('user_id', Auth::id());
            });

        // Auto update status to terlambat
        $allDetails = $query->get();
        foreach ($allDetails as $detail) {
            if ($detail->status === 'dipinjam') {
                $tanggalKembaliSeharusnya = $detail->loan->tanggal_pinjam->copy()->addDays($detail->lama_pinjam);
                if (now()->startOfDay()->greaterThan($tanggalKembaliSeharusnya)) {
                    $detail->update(['status' => 'terlambat']);
                }
            }
        }

        $query = LoanDetail::with(['book', 'loan'])
            ->whereHas('loan', function ($q) {
                $q->where('user_id', Auth::id());
            })->latest('updated_at');

        if ($status === 'dipinjam') {
            $query->whereIn('status', ['dipinjam', 'terlambat']);
        } elseif ($status === 'selesai') {
            $query->where('status', 'selesai');
        }

        $history = $query->paginate(10);

        return view('loans.history', compact('history', 'status'));
    }

    /**
     * Mengembalikan buku secara individu.
     */
    public function returnBook(LoanDetail $loanDetail): RedirectResponse
    {
        abort_if($loanDetail->loan->user_id !== Auth::id(), 403);

        if ($loanDetail->status === 'selesai') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        try {
            DB::beginTransaction();

            $loanDetail->update([
                'status' => 'selesai',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            $book = $loanDetail->book;
            $book->increment('stok_tersedia');
            if ($book->stok_tersedia > 0) {
                $book->update(['status_ketersediaan' => 'tersedia']);
            }

            DB::commit();

            return back()->with('success', 'Buku "' . $book->judul . '" berhasil dikembalikan. Stok telah diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pengembalian buku.');
        }
    }

    // ---------- HELPER METHODS ----------

    private function getCart(): array
    {
        return session(self::CART_SESSION_KEY, []);
    }

    private function saveCart(array $cart): void
    {
        session([self::CART_SESSION_KEY => $cart]);
    }

    /**
     * Mengubah cart array menjadi koleksi dengan data buku lengkap.
     */
    private function expandCart(array $cart): \Illuminate\Support\Collection
    {
        if (empty($cart)) {
            return collect();
        }

        $books = Book::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($data, $bookId) use ($books) {
            return [
                'book' => $books->get($bookId),
                'lama_pinjam' => $data['lama_pinjam'],
            ];
        })->filter(fn($item) => $item['book'] !== null);
    }
}