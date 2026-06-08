<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Loan merepresentasikan entitas Peminjaman pada ERD sistem.
 * Setiap loan memiliki satu user (peminjam) dan banyak buku via loan_details.
 */
class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'tenggat_waktu',
        'jumlah_buku',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tenggat_waktu' => 'date',
        'jumlah_buku' => 'integer',
    ];

    /**
     * Relasi: peminjaman dimiliki oleh satu user (peminjam).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: peminjaman memiliki banyak detail (buku-buku yang dipinjam).
     */
    public function details(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Relasi Many-to-Many ke Book via tabel `loan_details`.
     */
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'loan_details')
                    ->withPivot('lama_pinjam')
                    ->withTimestamps();
    }
}
