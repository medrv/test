<?php

namespace Medarbi\GeneralSettings;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Medarbi\GeneralSettings\Commands\GeneralSettingsCommand;

class GeneralSettingsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('general-settings')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_general_settings_table')
            ->hasCommand(GeneralSettingsCommand::class);
    }
}
