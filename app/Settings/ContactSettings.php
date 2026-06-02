<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public ?string $school_name = null;

    public ?string $address = null;

    public ?string $phone = null;

    public ?string $email = null;

    public ?string $google_maps_embed_url = null;

    public static function group(): string
    {
        return 'contact';
    }
}
