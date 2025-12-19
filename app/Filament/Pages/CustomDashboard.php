<?php

namespace App\Filament\Pages;

use App\Models\Kambing;
use App\Models\Ras;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard;

class CustomDashboard extends Dashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('Tambah Kambing')
                ->label('Tambah Kambing')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Kambing Baru')
                ->form([
                    TextInput::make('kode_kambing')->disabled()->default(fn () => generateKodeKambing()),
                    Select::make('kode_ras')->label('Ras')->options(fn () => Ras::query()->pluck('nama_ras', 'kode_ras')->toArray())->searchable()->preload()->required(),
                    DatePicker::make('tanggal_masuk')->required(),
                    Select::make('range_berat')->options([
                        '5-10' => '5–10 kg',
                        '10-15' => '10–15 kg',
                        '15-20' => '15–20 kg',
                        '20-30' => '20–30 kg',
                    ])->required(),
                    Select::make('jenis_kelamin')->options([
                        'Jantan' => 'Jantan',
                        'Betina' => 'Betina',
                    ])->required(),
                    TextInput::make('harga_beli')->numeric()->required(),
                    Select::make('status')->options([
                        'Tersedia' => 'Tersedia',
                        'Terjual' => 'Terjual',
                        'Perawatan' => 'Perawatan',
                    ])->default('Tersedia')->required(),
                    Placeholder::make('estimasi')
                        ->label('Estimasi Harga Jual')
                        ->content(function ($get) {
                            if (!$get('range_berat')) return '-';
                            [$min, $max] = explode('-', $get('range_berat'));

                            $harga = (int) config('settings.harga_per_kg', 50000);

                            $estimasiMin = ((int) $min) * $harga;
                            $estimasiMax = ((int) $max) * $harga;

                            return 'Rp '.number_format($estimasiMin, 0, ',', '.').' - Rp '.number_format($estimasiMax, 0, ',', '.');
                        }),
                ])
                ->action(function (array $data) {
                    [$min, $max] = explode('-', $data['range_berat']);

                    $harga = (int) config('settings.harga_per_kg', 50000);
                    $estimasiMax = ((int) $max) * $harga;

                    Kambing::create([
                        'kode_kambing' => generateKodeKambing(),
                        'kode_ras' => $data['kode_ras'],
                        'tanggal_masuk' => $data['tanggal_masuk'],
                        'range_berat' => $data['range_berat'],
                        'harga_beli' => (int) $data['harga_beli'],
                        'jenis_kelamin' => $data['jenis_kelamin'],
                        'status' => $data['status'],
                        'estimasi_harga_jual' => $estimasiMax,
                    ]);

                    Notification::make()->title('Kambing berhasil ditambahkan.')->success()->send();
                }),
        ];
    }
}
