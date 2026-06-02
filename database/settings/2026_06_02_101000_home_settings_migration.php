<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('home.hero_video', null);
        $this->migrator->add('home.welcome_title', 'Selamat Datang di SMAK Santa Maria Malang');
        $this->migrator->add('home.welcome_content', null);
        $this->migrator->add('home.total_students', 0);
    }
};
