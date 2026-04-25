<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'currency',
        'amount_idr',
        'rate',
        'amount_foreign',
        'status',
        'midtrans_order_id',
        'midtrans_payment_url',
    ];

    protected $casts = [
        'amount_idr'     => 'decimal:2',
        'rate'           => 'decimal:4',
        'amount_foreign' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label badge warna per status
     */
    public function getStatusLabelAttribute(): array
    {
        return match ($this->status) {
            'success' => ['label' => 'Berhasil', 'class' => 'badge-success'],
            'failed'  => ['label' => 'Gagal',    'class' => 'badge-danger'],
            default   => ['label' => 'Pending',  'class' => 'badge-warning'],
        };
    }

    /**
     * Format IDR
     */
    public function getFormattedAmountIdrAttribute(): string
    {
        return 'Rp ' . number_format($this->amount_idr, 0, ',', '.');
    }
}
