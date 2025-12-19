<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RasResource\Pages;
use App\Models\Ras;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RasResource extends Resource
{
    protected static ?string $model = Ras::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Manajemen Ras';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $modelLabel = 'Ras';

    protected static ?string $pluralModelLabel = 'Ras';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('kode_ras')
                    ->label('Kode Ras')
                    ->placeholder('RAS006')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),
                TextInput::make('nama_ras')
                    ->label('Nama Ras')
                    ->placeholder('Masukkan nama ras')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('Deskripsi tentang ras ini')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_ras')
                    ->label('Kode Ras')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_ras')
                    ->label('Nama Ras')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50)
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading('Edit Data Ras')
                    ->modalDescription('Ubah informasi ras kambing')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal'),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Hapus Data Ras')
                    ->modalDescription('Apakah Anda yakin ingin menghapus data ras ini?')
                    ->modalSubmitActionLabel('Hapus')
                    ->modalCancelActionLabel('Batal'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRas::route('/'),
        ];
    }
}
