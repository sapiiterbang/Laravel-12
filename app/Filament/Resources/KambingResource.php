<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KambingResource\Pages;
use App\Models\Kambing;
use App\Models\Ras;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class KambingResource extends Resource
{
    protected static ?string $model = Kambing::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Kambing';

    protected static ?string $modelLabel = 'Kambing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('kode_kambing')
                    ->label('Kode Kambing')
                    ->disabled()
                    ->default(fn () => generateKodeKambing()),
                Select::make('ras_id')
                    ->label('Ras')
                    ->relationship('ras', 'nama_ras')
                    ->preload()
                    ->searchable()
                    ->required(),
                DatePicker::make('tanggal_masuk')
                    ->label('Tanggal Masuk')
                    ->required(),
                Select::make('range_berat')
                    ->label('Range Berat (kg)')
                    ->options([
                        '5-10' => '5–10 kg',
                        '10-15' => '10–15 kg',
                        '15-20' => '15–20 kg',
                        '20-30' => '20–30 kg',
                    ])
                    ->required(),
                Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Jantan' => 'Jantan',
                        'Betina' => 'Betina',
                    ])
                    ->required(),
                TextInput::make('harga_beli')
                    ->label('Harga Beli')
                    ->numeric(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Terjual' => 'Terjual',
                        'Perawatan' => 'Perawatan',
                    ])
                    ->default('Tersedia')
                    ->required(),
                Placeholder::make('estimasi')
                    ->label('Estimasi Harga Jual')
                    ->content(function (callable $get) {
                        $range = $get('range_berat');
                        if (!$range) return '-';
                        [$min, $max] = explode('-', $range);
                        $harga = (int) config('settings.harga_per_kg', 50000);
                        $estimasiMin = ((int) $min) * $harga;
                        $estimasiMax = ((int) $max) * $harga;
                        return 'Rp '.number_format($estimasiMin, 0, ',', '.').' - Rp '.number_format($estimasiMax, 0, ',', '.');
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_kambing')->label('Kode')->searchable()->sortable(),
                TextColumn::make('ras.nama_ras')->label('Ras')->searchable()->sortable(),
                TextColumn::make('jenis_kelamin')->label('Kelamin')->badge(),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('estimasi_harga_jual')->label('Estimasi Jual')->money('IDR'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKambings::route('/'),
            'create' => Pages\CreateKambing::route('/create'),
            'edit' => Pages\EditKambing::route('/{record}/edit'),
        ];
    }
}
