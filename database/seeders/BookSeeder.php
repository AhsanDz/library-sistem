<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seeder ini mengisi tabel `books` dengan data dummy untuk
     * keperluan demo dan pengujian sistem.
     */
    public function run(): void
    {
        $books = [
            [
                'judul' => 'Algoritma & Pemrograman Dasar',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2016,
                'isbn' => '978-602-1514-91-7',
                'lokasi_rak' => '005.1 MUN a',
                'stok' => 5,
                'stok_tersedia' => 3,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Buku referensi utama untuk pembelajaran algoritma dan pemrograman dasar.',
            ],
            [
                'judul' => 'Struktur Data dan Algoritma',
                'penulis' => 'Thomas H. Cormen',
                'penerbit' => 'MIT Press',
                'tahun_terbit' => 2009,
                'isbn' => '978-026-203-384-0',
                'lokasi_rak' => '005.7 COR s',
                'stok' => 4,
                'stok_tersedia' => 0,
                'status_ketersediaan' => 'dipinjam',
                'deskripsi' => 'Pembahasan komprehensif mengenai struktur data dan analisis algoritma.',
            ],
            [
                'judul' => 'Pemrograman Web dengan PHP & MySQL',
                'penulis' => 'Budi Raharjo',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2019,
                'isbn' => '978-979-111-222-3',
                'lokasi_rak' => '005.276 RAH p',
                'stok' => 3,
                'stok_tersedia' => 2,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Panduan praktis membangun aplikasi web dinamis dengan PHP dan MySQL.',
            ],
            [
                'judul' => 'Jaringan Komputer: Top-Down Approach',
                'penulis' => 'James F. Kurose, Keith W. Ross',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2017,
                'isbn' => '978-013-359-414-0',
                'lokasi_rak' => '004.6 KUR j',
                'stok' => 2,
                'stok_tersedia' => 0,
                'status_ketersediaan' => 'terlambat',
                'deskripsi' => 'Pendekatan top-down dalam mempelajari jaringan komputer modern.',
            ],
            [
                'judul' => 'Dasar-Dasar Rekayasa Perangkat Lunak',
                'penulis' => 'Ian Sommerville',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2020,
                'isbn' => '978-013-394-303-0',
                'lokasi_rak' => '005.1 SOM d',
                'stok' => 5,
                'stok_tersedia' => 5,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Buku referensi utama mata kuliah Rekayasa Perangkat Lunak.',
            ],
            [
                'judul' => 'Clean Architecture',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2017,
                'isbn' => '978-013-449-416-6',
                'lokasi_rak' => '005.1 MAR c',
                'stok' => 3,
                'stok_tersedia' => 2,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Panduan arsitektur perangkat lunak yang bersih dan maintainable.',
            ],
            [
                'judul' => 'Design Patterns: Elements of Reusable OOP Software',
                'penulis' => 'Erich Gamma, Richard Helm',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1994,
                'isbn' => '978-020-163-361-0',
                'lokasi_rak' => '005.1 GAM d',
                'stok' => 2,
                'stok_tersedia' => 1,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Buku klasik tentang design patterns dalam pemrograman berorientasi objek.',
            ],
            [
                'judul' => 'The Pragmatic Programmer',
                'penulis' => 'Andrew Hunt, David Thomas',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 2019,
                'isbn' => '978-020-161-622-4',
                'lokasi_rak' => '005.1 HUN p',
                'stok' => 4,
                'stok_tersedia' => 3,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Panduan praktis untuk menjadi programmer yang lebih baik.',
            ],
            [
                'judul' => 'Sistem Basis Data',
                'penulis' => 'C.J. Date',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 2003,
                'isbn' => '978-032-119-784-9',
                'lokasi_rak' => '005.74 DAT s',
                'stok' => 3,
                'stok_tersedia' => 1,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Buku fundamental tentang konsep basis data relasional.',
            ],
            [
                'judul' => 'Artificial Intelligence: A Modern Approach',
                'penulis' => 'Stuart Russell, Peter Norvig',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2020,
                'isbn' => '978-013-461-099-3',
                'lokasi_rak' => '006.3 RUS a',
                'stok' => 3,
                'stok_tersedia' => 2,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Buku referensi standar untuk pembelajaran kecerdasan buatan.',
            ],
            [
                'judul' => 'Analisis dan Desain Sistem Informasi',
                'penulis' => 'Jogiyanto Hartono',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2018,
                'isbn' => '978-979-029-712-3',
                'lokasi_rak' => '004.21 JOG a',
                'stok' => 4,
                'stok_tersedia' => 4,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Pembahasan lengkap mengenai analisis dan desain sistem informasi.',
            ],
            [
                'judul' => 'Pengantar Manajemen Proyek Teknologi Informasi',
                'penulis' => 'Kathy Schwalbe',
                'penerbit' => 'Cengage Learning',
                'tahun_terbit' => 2019,
                'isbn' => '978-133-756-227-1',
                'lokasi_rak' => '658.4 SCH p',
                'stok' => 2,
                'stok_tersedia' => 1,
                'status_ketersediaan' => 'tersedia',
                'deskripsi' => 'Panduan komprehensif manajemen proyek TI dengan metodologi modern.',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
