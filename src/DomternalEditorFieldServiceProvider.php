<?php

namespace JeffersonGoncalves\Filament\DomternalEditorField;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class DomternalEditorFieldServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-domternal-editor-field')
            ->hasConfigFile()
            ->hasViews();
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            AlpineComponent::make('filament-domternal-editor-field', __DIR__.'/../resources/dist/filament-domternal-editor-field.js'),
            Css::make('filament-domternal-editor-field', __DIR__.'/../resources/dist/filament-domternal-editor-field.css')->loadedOnRequest(),
        ], 'jeffersongoncalves/filament-domternal-editor-field');
    }
}
