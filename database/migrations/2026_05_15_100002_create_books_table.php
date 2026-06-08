<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel `books` merepresentasikan entitas Buku pada ERD physical
     * sistem peminjaman buku perpustakaan.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('penulis', 100);
            $table->string('penerbit', 100)->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('lokasi_rak', 50)->nullable();
            $table->string('cover_url')->nullable();
            $table->integer('stok')->default(1);
            $table->integer('stok_tersedia')->default(1);
            $table->enum('status_ketersediaan', ['tersedia', 'dipinjam', 'terlambat'])
                  ->default('tersedia');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->index('judul');
            $table->index('penulis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
