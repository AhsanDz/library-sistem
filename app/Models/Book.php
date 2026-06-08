<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Book merepresentasikan entitas Buku pada ERD sistem
 * peminjaman buku perpustakaan.
 */
class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'lokasi_rak',
        'cover_url',
        'stok',
        'stok_tersedia',
        'status_ketersediaan',
        'deskripsi',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'stok' => 'integer',
        'stok_tersedia' => 'integer',
    ];

    /**
     * Relasi: satu buku dapat muncul pada banyak detail peminjaman.
     */
    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Relasi Many-to-Many ke Loan via tabel `loan_details`.
     */
    public function loans(): BelongsToMany
    {
        return $this->belongsToMany(Loan::class, 'loan_details')
                    ->withPivot('lama_pinjam')
                    ->withTimestamps();
    }

    /**
     * Scope: hanya buku yang masih tersedia (stok_tersedia > 0).
     */
    public function scopeAvailable($query)
    {
        return $query->where('stok_tersedia', '>', 0);
    }

    /**
     * Accessor: label status yang user-friendly.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_ketersediaan) {
            'tersedia' => 'Tersedia',
            'dipinjam' => 'Dipinjam',
            'terlambat' => 'Terlambat',
            default => 'Tidak Diketahui',
        };
    }
}
