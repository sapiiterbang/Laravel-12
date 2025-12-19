<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ras extends Model
{
    protected $table = 'ras';

    protected $fillable = [
        'kode_ras',
        'nama_ras',
        'keterangan',
    ];

    public function kambing(): HasMany
    {
        return $this->hasMany(Kambing::class, 'ras_id');
    }
}
