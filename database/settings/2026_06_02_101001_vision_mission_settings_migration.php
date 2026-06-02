<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('vision_mission.vision', null);
        $this->migrator->add('vision_mission.mission', null);
    }
};
