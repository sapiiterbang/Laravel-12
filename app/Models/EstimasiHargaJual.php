<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstimasiHargaJual extends Model
{
    protected $table = 'estimasi_harga_jual';

    protected $fillable = [
        'kode_estimasi',
        'range_berat',
        'estimasi_harga',
        'keterangan',
    ];

    public function kambing(): HasMany
    {
        return $this->hasMany(Kambing::class, 'estimasi_harga_id');
    }
}
