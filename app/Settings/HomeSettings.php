<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomeSettings extends Settings
{
    public ?string $school_logo = null;

    public string $hero_video_type = 'upload';

    public ?string $hero_video_file = null;

    public ?string $hero_video_youtube_url = null;

    public string $welcome_title = 'Selamat Datang di SMAK Santa Maria Malang';

    public ?string $welcome_content = null;

    public int $total_students = 0;

    public static function group(): string
    {
        return 'home';
    }
}
