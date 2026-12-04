<?php

namespace JeffersonGoncalves\Filament\DomternalEditorField\Forms\Components;

use Closure;
use Filament\Forms\Components\Concerns\HasPlaceholder;
use Filament\Forms\Components\Field;

class DomternalEditor extends Field
{
    use HasPlaceholder;

    protected string $view = 'filament-domternal-editor-field::components.domternal-editor';

    protected string|Closure|null $outputFormat = null;

    protected string|Closure|null $preset = null;

    protected bool|Closure|null $hasToolbar = null;

    /** @var array<int, string>|Closure|null */
    protected array|Closure|null $toolbarLayout = null;

    protected bool|Closure|null $hasBubbleMenu = null;

    protected bool|Closure|null $hasDarkMode = null;

    protected string|Closure|null $minHeight = null;

    public function json(bool|Closure $condition = true): static
    {
        $this->outputFormat = fn (): string => $this->evaluate($condition) ? 'json' : 'html';

        return $this;
    }

    public function preset(string|Closure $preset): static
    {
        $this->preset = $preset;

        return $this;
    }

    public function toolbar(bool|Closure $condition = true): static
    {
        $this->hasToolbar = $condition;

        return $this;
    }

    /**
     * @param  array<int, string>|Closure|null  $layout
     */
    public function toolbarLayout(array|Closure|null $layout): static
    {
        $this->toolbarLayout = $layout;

        return $this;
    }

    public function bubbleMenu(bool|Closure $condition = true): static
    {
        $this->hasBubbleMenu = $condition;

        return $this;
    }

    public function darkMode(bool|Closure $condition = true): static
    {
        $this->hasDarkMode = $condition;

        return $this;
    }

    public function minHeight(string|Closure $height): static
    {
        $this->minHeight = $height;

        return $this;
    }

    public function getOutputFormat(): string
    {
        return $this->evaluate($this->outputFormat) ?? config('filament-domternal-editor-field.output_format', 'html');
    }

    public function getPreset(): string
    {
        return $this->evaluate($this->preset) ?? config('filament-domternal-editor-field.preset', 'classic');
    }

    public function hasToolbar(): bool
    {
        return (bool) ($this->evaluate($this->hasToolbar) ?? config('filament-domternal-editor-field.toolbar', true));
    }

    /**
     * @return array<int, string>|null
     */
    public function getToolbarLayout(): ?array
    {
        return $this->evaluate($this->toolbarLayout) ?? config('filament-domternal-editor-field.toolbar_layout');
    }

    public function hasBubbleMenu(): bool
    {
        return (bool) ($this->evaluate($this->hasBubbleMenu) ?? config('filament-domternal-editor-field.bubble_menu', true));
    }

    public function hasDarkMode(): bool
    {
        return (bool) ($this->evaluate($this->hasDarkMode) ?? config('filament-domternal-editor-field.dark_mode', true));
    }

    public function getMinHeight(): string
    {
        return $this->evaluate($this->minHeight) ?? config('filament-domternal-editor-field.min_height', '16rem');
    }
}
