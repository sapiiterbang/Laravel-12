<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenjualanHeader extends Model
{
    use HasFactory;

    protected $table = 'penjualan_header';

    protected $fillable = [
        'nomor_penjualan',
        'tanggal_penjualan',
        'nama_pembeli',
        'nomor_contact',
        'alamat_pembeli',
        'user_id',
        'total',
        'payment_status',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
        'total' => 'integer',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(PenjualanDetail::class, 'penjualan_header_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'penjualan_header_id');
    }

    /**
     * Check if payment is confirmed
     */
    public function isPaymentConfirmed(): bool
    {
        return $this->payment_status === 'confirmed';
    }
}
