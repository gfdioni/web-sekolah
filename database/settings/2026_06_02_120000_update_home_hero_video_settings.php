<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('home.hero_video_type', 'upload');
        $this->migrator->add('home.hero_video_file', null);
        $this->migrator->add('home.hero_video_youtube_url', null);
        $this->migrator->delete('home.hero_video');
    }
};
