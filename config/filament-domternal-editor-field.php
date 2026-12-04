<?php

return [
    // State format saved to the model: 'html' (string) or 'json' (ProseMirror document, cast the column to array)
    'output_format' => 'html',

    // Editing preset: 'classic' or 'notion'
    'preset' => 'classic',

    // Show the toolbar above the editor
    'toolbar' => true,

    // Custom toolbar layout, e.g. ['bold', 'italic', '|', 'heading', '|', 'undo', 'redo']; null = all items
    'toolbar_layout' => null,

    // Show the floating bubble menu on text selection
    'bubble_menu' => true,

    // Follow Filament's dark mode (adds .dm-theme-dark when <html> has .dark)
    'dark_mode' => true,

    // Minimum editor height (any CSS length)
    'min_height' => '16rem',
];
