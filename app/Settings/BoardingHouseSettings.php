<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class BoardingHouseSettings extends Settings
{
    public string $title = 'Asrama SMAK Santa Maria Malang';

    public ?string $content = null;

    public static function group(): string
    {
        return 'boarding_house';
    }
}
