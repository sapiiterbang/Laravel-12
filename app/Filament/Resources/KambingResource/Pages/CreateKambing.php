<?php

namespace App\Filament\Resources\KambingResource\Pages;

use App\Filament\Resources\KambingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKambing extends CreateRecord
{
    protected static string $resource = KambingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['kode_kambing'] = generateKodeKambing();
        if (!empty($data['range_berat'])) {
            [$min, $max] = explode('-', $data['range_berat']);
            $harga = (int) config('settings.harga_per_kg', 50000);
            $data['estimasi_harga_jual'] = ((int) $max) * $harga;
        }
        return $data;
    }
}
