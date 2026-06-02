<?php

namespace App\Filament\Pages;

use App\Settings\ContactSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageContactSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return 'Website';
    }

    protected string $view = 'filament.pages.manage-contact-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(ContactSettings::class);

        $this->form->fill([
            'school_name' => $settings->school_name,
            'address' => $settings->address,
            'phone' => $settings->phone,
            'email' => $settings->email,
            'google_maps_embed_url' => $settings->google_maps_embed_url,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Sekolah')
                    ->schema([
                        Forms\Components\TextInput::make('school_name')
                            ->label('Nama Sekolah')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Kontak')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(50),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                    ]),

                Section::make('Peta')
                    ->schema([
                        Forms\Components\Textarea::make('google_maps_embed_url')
                            ->label('Google Maps Embed URL')
                            ->helperText('Salin URL embed dari Google Maps')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->action('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = app(ContactSettings::class);
        $settings->school_name = $data['school_name'];
        $settings->address = $data['address'] ?? null;
        $settings->phone = $data['phone'] ?? null;
        $settings->email = $data['email'] ?? null;
        $settings->google_maps_embed_url = $data['google_maps_embed_url'] ?? null;
        $settings->save();

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
