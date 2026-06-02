<?php

namespace App\Filament\Pages;

use App\Settings\VisionMissionSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageVisionMissionSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return 'Website';
    }

    protected string $view = 'filament.pages.manage-vision-mission-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(VisionMissionSettings::class);

        $this->form->fill([
            'vision' => $settings->vision,
            'mission' => $settings->mission,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Vision & Mission')
                    ->schema([
                        Forms\Components\RichEditor::make('vision')
                            ->label('Vision')
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('mission')
                            ->label('Mission')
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

        $settings = app(VisionMissionSettings::class);
        $settings->vision = $data['vision'];
        $settings->mission = $data['mission'];
        $settings->save();

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
