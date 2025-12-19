<?php

use App\Models\Kambing;

if (!function_exists('generateKodeKambing')) {
    function generateKodeKambing(): string
    {
        $last = Kambing::query()->orderBy('kode_kambing', 'desc')->first();
        $num = $last ? (int) substr($last->kode_kambing, 2) + 1 : 1;
        return 'KM' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
