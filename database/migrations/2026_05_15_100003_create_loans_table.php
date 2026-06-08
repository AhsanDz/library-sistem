<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel `loans` merepresentasikan entitas Peminjaman pada ERD physical,
     * yaitu transaksi peminjaman buku oleh seorang peminjam (user).
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_pinjam');
            $table->date('tenggat_waktu');
            $table->integer('jumlah_buku');
            $table->enum('status', ['dikonfirmasi', 'selesai', 'dibatalkan'])
                  ->default('dikonfirmasi');
            $table->timestamps();

            $table->index('tanggal_pinjam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
