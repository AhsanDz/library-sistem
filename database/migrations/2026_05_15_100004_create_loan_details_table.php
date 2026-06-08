<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel `loan_details` merupakan tabel jembatan (junction table) yang
     * menghubungkan tabel `loans` dengan `books` untuk menangani relasi
     * Many-to-Many pada ERD physical (entitas Dipinjam).
     *
     * Setiap baris merepresentasikan satu buku dalam sebuah transaksi
     * peminjaman, lengkap dengan durasi peminjaman per buku.
     */
    public function up(): void
    {
        Schema::create('loan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->integer('lama_pinjam'); // dalam satuan hari (maks 3)
            $table->timestamps();

            $table->index(['loan_id', 'book_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_details');
    }
};
