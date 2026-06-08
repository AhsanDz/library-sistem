<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model LoanDetail merepresentasikan entitas Dipinjam pada ERD,
 * berfungsi sebagai junction table antara Loan dan Book untuk
 * menangani relasi Many-to-Many.
 */
class LoanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'book_id',
        'lama_pinjam',
        'status',
        'tanggal_kembali',
    ];

    protected $casts = [
        'lama_pinjam' => 'integer',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Relasi: detail ini milik satu transaksi peminjaman.
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Relasi: detail ini merujuk ke satu buku.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
