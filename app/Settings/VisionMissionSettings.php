<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class VisionMissionSettings extends Settings
{
    public ?string $vision = null;

    public ?string $mission = null;

    public static function group(): string
    {
        return 'vision_mission';
    }
}
