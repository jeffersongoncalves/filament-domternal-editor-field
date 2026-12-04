<?php

namespace JeffersonGoncalves\Filament\DomternalEditorField;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class DomternalEditorFieldServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-domternal-editor-field')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigrations();
    }
}
