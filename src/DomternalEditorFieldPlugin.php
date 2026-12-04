<?php

namespace JeffersonGoncalves\Filament\DomternalEditorField;

use Filament\Contracts\Plugin;
use Filament\Panel;

class DomternalEditorFieldPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-domternal-editor-field';
    }

    public function register(Panel $panel): void
    {
    }

    public function boot(Panel $panel): void
    {
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }
}
