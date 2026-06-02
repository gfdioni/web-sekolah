<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('contact.school_name', 'SMAK Santa Maria Malang');
        $this->migrator->add('contact.address', null);
        $this->migrator->add('contact.phone', null);
        $this->migrator->add('contact.email', null);
        $this->migrator->add('contact.google_maps_embed_url', null);
    }
};
