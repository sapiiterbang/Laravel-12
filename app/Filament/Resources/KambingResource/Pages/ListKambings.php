<?php

namespace App\Filament\Resources\KambingResource\Pages;

use App\Filament\Resources\KambingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKambings extends ListRecords
{
    protected static string $resource = KambingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
