<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda (Home) sistem peminjaman buku.
     *
     * Halaman ini menjadi pre-condition untuk semua use case (NFR-01),
     * menyediakan akses ke fitur pencarian dan peminjaman buku.
     */
    public function index(): View
    {
        $stats = [
            'total_buku' => Book::count(),
            'buku_tersedia' => Book::where('status_ketersediaan', 'tersedia')->sum('stok_tersedia'),
        ];

        return view('home', compact('stats'));
    }
}
