<?php

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentAsset;
use JeffersonGoncalves\Filament\DomternalEditorField\Forms\Components\DomternalEditor;
use Livewire\Component;
use Livewire\Livewire;

class DomternalEditorTestForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(['content' => '<p>Hello</p>']);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DomternalEditor::make('content')
                    ->placeholder('Write here')
                    ->toolbarLayout(['bold', 'italic'])
                    ->minHeight('200px')
                    ->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $this->form->getState();
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}</div>';
    }
}

it('registers config, views and assets', function () {
    expect(config('filament-domternal-editor-field.output_format'))->toBe('html')
        ->and(view()->exists('filament-domternal-editor-field::components.domternal-editor'))->toBeTrue()
        ->and(FilamentAsset::getAlpineComponentSrc('filament-domternal-editor-field', 'jeffersongoncalves/filament-domternal-editor-field'))
        ->toContain('filament-domternal-editor-field');
});

it('loads defaults from config', function () {
    $field = DomternalEditor::make('content');

    expect($field->getOutputFormat())->toBe('html')
        ->and($field->getPreset())->toBe('classic')
        ->and($field->hasToolbar())->toBeTrue()
        ->and($field->getToolbarLayout())->toBeNull()
        ->and($field->hasBubbleMenu())->toBeTrue()
        ->and($field->hasDarkMode())->toBeTrue()
        ->and($field->getMinHeight())->toBe('16rem');
});

it('applies fluent options', function () {
    $field = DomternalEditor::make('content')
        ->json()
        ->preset('notion')
        ->toolbar(false)
        ->toolbarLayout(['bold', '|', 'undo'])
        ->bubbleMenu(false)
        ->darkMode(false)
        ->minHeight('10rem');

    expect($field->getOutputFormat())->toBe('json')
        ->and($field->getPreset())->toBe('notion')
        ->and($field->hasToolbar())->toBeFalse()
        ->and($field->getToolbarLayout())->toBe(['bold', '|', 'undo'])
        ->and($field->hasBubbleMenu())->toBeFalse()
        ->and($field->hasDarkMode())->toBeFalse()
        ->and($field->getMinHeight())->toBe('10rem');
});

it('renders inside a form and validates state', function () {
    Livewire::test(DomternalEditorTestForm::class)
        ->assertSee('domternalEditorComponent', false)
        ->assertSee('Write here', false)
        ->assertSee('filament-domternal-editor-field.css', false)
        ->assertSee('--fi-domternal-min-height: 200px', false)
        ->assertSet('data.content', '<p>Hello</p>')
        ->call('save')
        ->assertHasNoErrors()
        ->set('data.content', null)
        ->call('save')
        ->assertHasErrors(['data.content' => 'required']);
});
