<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Config;

class HargaKambingSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.harga-kambing-settings';

    protected static ?string $navigationLabel = 'Pengaturan Harga Kambing';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'harga_per_kg' => (int) Config::get('settings.harga_per_kg', 50000),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('harga_per_kg')
                    ->label('Harga per Kg (IDR)')
                    ->numeric()
                    ->required()
                    ->default(50000),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $value = (int) ($data['harga_per_kg'] ?? 50000);

        Setting::updateOrCreate(
            ['key' => 'harga_per_kg'],
            ['value' => (string) $value]
        );

        // update runtime config so it reflects immediately
        Config::set('settings.harga_per_kg', $value);

        Notification::make()->title('Pengaturan disimpan.')->success()->send();
    }
}
