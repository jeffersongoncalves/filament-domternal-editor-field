@php
    use Filament\Support\Facades\FilamentAsset;

    $statePath = $getStatePath();
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        wire:ignore
        x-ignore
        ax-load
        ax-load-src="{{ FilamentAsset::getAlpineComponentSrc('filament-domternal-editor-field', 'jeffersongoncalves/filament-domternal-editor-field') }}"
        x-load-css="[@js(FilamentAsset::getStyleHref('filament-domternal-editor-field', 'jeffersongoncalves/filament-domternal-editor-field'))]"
        x-data="domternalEditorComponent({
            state: $wire.{{ $applyStateBindingModifiers("entangle('{$statePath}')", isOptimisticallyLive: false) }},
            isDisabled: @js($isDisabled()),
            outputFormat: @js($getOutputFormat()),
            placeholder: @js($getPlaceholder()),
            preset: @js($getPreset()),
            hasToolbar: @js($hasToolbar()),
            toolbarLayout: @js($getToolbarLayout()),
            hasBubbleMenu: @js($hasBubbleMenu()),
            hasDarkMode: @js($hasDarkMode()),
        })"
        @class([
            'fi-fo-domternal-editor',
            'is-invalid' => $errors->has($statePath),
        ])
        style="--fi-domternal-min-height: {{ $getMinHeight() }};"
    >
        <div x-ref="toolbar" class="dm-toolbar-host"></div>
        <div x-ref="editor" class="dm-editor"></div>
        <div x-ref="bubbleMenu" class="dm-bubble-menu"></div>
    </div>
</x-dynamic-component>
