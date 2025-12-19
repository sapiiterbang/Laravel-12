<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kambing extends Model
{
    protected $table = 'kambing';

    protected $fillable = [
        'kode_kambing',
        'ras_id',
        'tanggal_masuk',
        'range_berat',
        'harga_beli',
        'jenis_kelamin',
        'status',
        'estimasi_harga_id',
    ];

    public function ras(): BelongsTo
    {
        return $this->belongsTo(Ras::class, 'ras_id');
    }

    public function estimasiHarga(): BelongsTo
    {
        return $this->belongsTo(EstimasiHargaJual::class, 'estimasi_harga_id');
    }
}
