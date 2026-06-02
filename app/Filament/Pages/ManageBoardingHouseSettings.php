<?php

namespace App\Filament\Pages;

use App\Settings\BoardingHouseSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageBoardingHouseSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return 'Website';
    }

    protected string $view = 'filament.pages.manage-boarding-house-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(BoardingHouseSettings::class);

        $this->form->fill([
            'title' => $settings->title,
            'content' => $settings->content,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Boarding House (Asrama)')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('content')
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

        $settings = app(BoardingHouseSettings::class);
        $settings->title = $data['title'];
        $settings->content = $data['content'];
        $settings->save();

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
