<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    use HasFactory;

    protected $table = 'penjualan_detail';

    protected $fillable = [
        'penjualan_header_id',
        'kambing_id',
        'harga_jual',
        'range_berat',
        'estimasi_harga',
    ];

    protected $casts = [
        'harga_jual' => 'integer',
        'estimasi_harga' => 'integer',
    ];

    public function header()
    {
        return $this->belongsTo(PenjualanHeader::class, 'penjualan_header_id');
    }

    public function penjualanHeader()
    {
        return $this->belongsTo(PenjualanHeader::class, 'penjualan_header_id');
    }

    public function kambing()
    {
        return $this->belongsTo(Kambing::class);
    }
}
