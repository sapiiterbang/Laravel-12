<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'penjualan_header_id',
        'method',
        'payment_method_id',
        'amount',
        'status',
        'proof_path',
        'notes',
        'confirmed_by',
        'confirmed_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'confirmed_at' => 'datetime',
    ];

    /**
     * Relationship to PenjualanHeader
     */
    public function penjualanHeader(): BelongsTo
    {
        return $this->belongsTo(PenjualanHeader::class, 'penjualan_header_id');
    }

    /**
     * Relationship to PaymentMethod
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    /**
     * Relationship to User who confirmed
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /**
     * Get proof URL accessor
     */
    public function getProofUrlAttribute(): ?string
    {
        if (!$this->proof_path) {
            return null;
        }
        return Storage::url($this->proof_path);
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is confirmed
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if payment is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'amber',
            'confirmed' => 'emerald',
            'rejected' => 'red',
            default => 'slate',
        };
    }

    /**
     * Get status label in Indonesian
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'rejected' => 'Ditolak',
            default => $this->status,
        };
    }
}
