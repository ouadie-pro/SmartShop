<?php
function renderButton($attrs = []) {
    $variant = $attrs['variant'] ?? 'primary';
    $size = $attrs['size'] ?? 'md';
    $href = $attrs['href'] ?? null;
    $icon = $attrs['icon'] ?? null;
    $label = $attrs['label'] ?? 'Button';
    $class = $attrs['class'] ?? '';
    $attributes = $attrs['attributes'] ?? '';

    $base = 'inline-flex items-center justify-center font-medium rounded-xl transition-all duration-200 focus-ring';

    $variants = [
        'primary' => 'text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 shadow-sm hover:shadow-md',
        'secondary' => 'text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200',
        'outline' => 'text-gray-700 bg-white hover:bg-gray-50 border border-gray-200',
        'ghost' => 'text-gray-600 hover:text-gray-900 hover:bg-gray-100',
        'danger' => 'text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 shadow-sm',
        'success' => 'text-white bg-gradient-to-r from-secondary-600 to-secondary-700 hover:from-secondary-700 hover:to-secondary-800 shadow-sm',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs gap-1.5',
        'md' => 'px-5 py-2.5 text-sm gap-2',
        'lg' => 'px-6 py-3 text-base gap-2',
        'xl' => 'px-8 py-4 text-lg gap-3',
    ];

    $classes = trim("$base {$variants[$variant]} {$sizes[$size]} $class");

    $iconHtml = $icon ? "<i data-lucide=\"$icon\" class=\"w-4 h-4\"></i> " : '';

    if ($href) {
        return "<a href=\"$href\" class=\"$classes\" $attributes>{$iconHtml}{$label}</a>";
    }

    return "<button type=\"button\" class=\"$classes\" $attributes>{$iconHtml}{$label}</button>";
}
