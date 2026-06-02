<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('boarding_house.title', 'Asrama SMAK Santa Maria Malang');
        $this->migrator->add('boarding_house.content', null);
    }
};
