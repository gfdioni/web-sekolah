<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->delete('home.school_motto');
        $this->migrator->delete('home.total_teachers');
    }
};
