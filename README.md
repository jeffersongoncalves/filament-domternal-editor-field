<div class="filament-hidden">

![Filament Domternal Editor Field](https://raw.githubusercontent.com/jeffersongoncalves/filament-domternal-editor-field/3.x/art/jeffersongoncalves-filament-domternal-editor-field.png)

</div>

# Filament Domternal Editor Field

[![Latest Version on Packagist](https://img.shields.io/packagist/v/jeffersongoncalves/filament-domternal-editor-field.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-domternal-editor-field)
[![Total Downloads](https://img.shields.io/packagist/dt/jeffersongoncalves/filament-domternal-editor-field.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-domternal-editor-field)

A Filament form field that integrates the [Domternal](https://domternal.dev) rich text editor (built on ProseMirror) into your forms, with toolbar, bubble menu, HTML or JSON output and automatic dark mode.

## Compatibility

| Branch | Filament | Laravel |
|--------|----------|---------|
| 1.x    | 3.x      | 11.x – 13.x |
| 2.x    | 4.x      | 11.x – 13.x |
| 3.x    | 5.x      | 12.x – 13.x |

## Installation

```bash
composer require jeffersongoncalves/filament-domternal-editor-field
```

Optionally publish the config file:

```bash
php artisan vendor:publish --tag="filament-domternal-editor-field-config"
```

The editor assets are bundled with the package and loaded only on pages that render the field — no CDN, no build step in your app.

## Usage

```php
use JeffersonGoncalves\Filament\DomternalEditorField\Forms\Components\DomternalEditor;

DomternalEditor::make('content')
    ->placeholder('Write something…')
    ->required();
```

### Options

```php
DomternalEditor::make('content')
    ->json()                                   // store the ProseMirror JSON document instead of HTML
    ->preset('notion')                         // 'classic' (default) or 'notion'
    ->toolbar(false)                           // hide the toolbar
    ->toolbarLayout(['bold', 'italic', 'underline', '|', 'heading', '|', 'undo', 'redo'])
    ->bubbleMenu(false)                        // hide the selection bubble menu
    ->darkMode(false)                          // don't follow Filament's dark mode
    ->minHeight('20rem');
```

When using `->json()`, cast the column to `array` on your model.

Empty editors are saved as `null`, so `->required()` works as expected.

> **Security:** Domternal does not sanitize HTML. Sanitize the stored HTML (e.g. with `mews/purifier`) before rendering it outside the editor.

### Config defaults

```php
return [
    'output_format' => 'html',
    'preset' => 'classic',
    'toolbar' => true,
    'toolbar_layout' => null,
    'bubble_menu' => true,
    'dark_mode' => true,
    'min_height' => '16rem',
];
```

## Development

```bash
pnpm install
pnpm run build   # rebuilds resources/dist
composer test
composer analyse
composer format
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [Jefferson Gonçalves](https://github.com/jeffersongoncalves)
- [Domternal](https://github.com/domternal/domternal)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
