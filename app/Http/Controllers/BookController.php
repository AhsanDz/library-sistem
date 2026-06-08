<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Controller untuk Use Case US-01: Mencari Buku.
 *
 * Memenuhi requirement:
 * - FR-01: Halaman pencarian buku
 * - FR-02: Input judul & tampilkan hasil
 * - FR-03: Pesan error jika buku tidak ditemukan
 * - FR-04: Pesan error koneksi database
 */
class BookController extends Controller
{
    /**
     * Menampilkan halaman pencarian buku beserta hasilnya.
     *
     * Pencarian dilakukan pada kolom judul, penulis, atau ISBN
     * menggunakan operator LIKE (case-insensitive).
     */
    public function index(Request $request): View|RedirectResponse
    {
        $query = trim((string) $request->input('q', ''));

        try {
            $booksQuery = Book::query();

            if ($query !== '') {
                $booksQuery->where(function ($q) use ($query) {
                    $q->where('judul', 'like', "%{$query}%")
                      ->orWhere('penulis', 'like', "%{$query}%")
                      ->orWhere('isbn', 'like', "%{$query}%");
                });
            }

            $books = $booksQuery->orderBy('judul')->paginate(12)->withQueryString();

            return view('books.search', [
                'books' => $books,
                'query' => $query,
                'totalResults' => $books->total(),
            ]);
        } catch (\Throwable $e) {
            // SR-01.5 / FR-04: Tampilkan error jika database gagal diakses.
            Log::error('Database error pada pencarian buku: ' . $e->getMessage());

            return redirect()
                ->route('home')
                ->with('error', 'Koneksi database gagal. Silakan coba beberapa saat lagi.');
        }
    }

    /**
     * Menampilkan detail buku tertentu.
     */
    public function show(Book $book): View
    {
        return view('books.show', compact('book'));
    }
}
