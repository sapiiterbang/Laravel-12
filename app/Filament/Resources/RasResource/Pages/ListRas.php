<?php

namespace App\Filament\Resources\RasResource\Pages;

use App\Filament\Resources\RasResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRas extends ListRecords
{
    protected static string $resource = RasResource::class;

    protected ?string $heading = 'Manajemen Ras';

    protected ?string $subheading = 'Kelola data ras kambing';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Tambah Ras')
                ->modalHeading('Tambah Ras Baru')
                ->modalDescription('Masukkan informasi ras kambing baru')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false),
        ];
    }
}

