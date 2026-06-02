<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use TomatoPHP\FilamentCms\Services\Contracts\CmsType;
use TomatoPHP\FilamentCms\Services\FilamentCMSTypes;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        View::share('homeSettings', app(\App\Settings\HomeSettings::class));
        View::share('contactSettings', app(\App\Settings\ContactSettings::class));

        FilamentCMSTypes::register([
            CmsType::make('post')
                ->label('Post')
                ->icon('heroicon-o-document-text')
                ->color('gray'),
            CmsType::make('page')
                ->label('Page')
                ->icon('heroicon-o-document')
                ->color('primary'),
            CmsType::make('news')
                ->label('News')
                ->icon('heroicon-o-newspaper')
                ->color('success'),
            CmsType::make('gallery')
                ->label('Gallery')
                ->icon('heroicon-o-photo')
                ->color('warning'),
            CmsType::make('extracurricular')
                ->label('Extracurricular')
                ->icon('heroicon-o-puzzle-piece')
                ->color('info'),
            CmsType::make('boarding')
                ->label('Boarding House')
                ->icon('heroicon-o-building-library')
                ->color('danger'),
        ]);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
