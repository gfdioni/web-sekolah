<?php

namespace App\Filament\Pages;

use App\Settings\HomeSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ManageHomeSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return 'Website';
    }

    protected string $view = 'filament.pages.manage-home-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(HomeSettings::class);

        $this->form->fill([
            'school_logo' => $settings->school_logo,
            'hero_video_type' => $settings->hero_video_type,
            'hero_video_file' => $settings->hero_video_file,
            'hero_video_youtube_url' => $settings->hero_video_youtube_url,
            'welcome_title' => $settings->welcome_title,
            'welcome_content' => $settings->welcome_content,
            'total_students' => $settings->total_students,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Sekolah')
                    ->description('Logo sekolah yang ditampilkan di navbar dan hero')
                    ->schema([
                        Forms\Components\FileUpload::make('school_logo')
                            ->label('Logo Sekolah')
                            ->image()
                            ->disk('public')
                            ->maxSize(2048)
                            ->directory('settings')
                            ->columnSpanFull(),
                    ]),

                Section::make('Hero Video')
                    ->description('Pilih sumber video untuk bagian hero di halaman utama')
                    ->schema([
                        Forms\Components\Radio::make('hero_video_type')
                            ->label('Sumber Video')
                            ->options([
                                'upload' => 'Upload Video',
                                'youtube' => 'YouTube URL',
                            ])
                            ->default('upload')
                            ->live()
                            ->required(),

                        Forms\Components\FileUpload::make('hero_video_file')
                            ->label('Video File')
                            ->acceptedFileTypes(['video/mp4', 'video/webm'])
                            ->disk('public')
                            ->maxSize(51200)
                            ->directory('settings')
                            ->visible(fn (Get $get): bool => $get('hero_video_type') === 'upload')
                            ->required(fn (Get $get): bool => $get('hero_video_type') === 'upload'),

                        Forms\Components\TextInput::make('hero_video_youtube_url')
                            ->label('YouTube URL')
                            ->placeholder('https://www.youtube.com/watch?v=xxxx')
                            ->url()
                            ->visible(fn (Get $get): bool => $get('hero_video_type') === 'youtube')
                            ->required(fn (Get $get): bool => $get('hero_video_type') === 'youtube'),
                    ]),

                Section::make('Welcome Section')
                    ->schema([
                        Forms\Components\TextInput::make('welcome_title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('welcome_content')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistics')
                    ->schema([
                        Forms\Components\TextInput::make('total_students')
                            ->label('Total Students')
                            ->required()
                            ->numeric()
                            ->minValue(0),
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

        $settings = app(HomeSettings::class);
        $settings->school_logo = $data['school_logo'] ?? null;
        $settings->hero_video_type = $data['hero_video_type'];
        $settings->hero_video_file = $data['hero_video_file'] ?? null;
        $settings->hero_video_youtube_url = $data['hero_video_youtube_url'] ?? null;
        $settings->welcome_title = $data['welcome_title'];
        $settings->welcome_content = $data['welcome_content'];
        $settings->total_students = $data['total_students'];
        $settings->save();

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
