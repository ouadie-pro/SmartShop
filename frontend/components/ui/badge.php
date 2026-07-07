<?php
function renderBadge($attrs = []) {
    $variant = $attrs['variant'] ?? 'primary';
    $label = $attrs['label'] ?? 'Badge';
    $size = $attrs['size'] ?? 'sm';
    $class = $attrs['class'] ?? '';
    $icon = $attrs['icon'] ?? null;

    $variants = [
        'primary' => 'bg-primary-50 text-primary-700 border-primary-200',
        'secondary' => 'bg-secondary-50 text-secondary-700 border-secondary-200',
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
        'danger' => 'bg-red-50 text-red-700 border-red-200',
        'info' => 'bg-blue-50 text-blue-700 border-blue-200',
        'gray' => 'bg-gray-100 text-gray-700 border-gray-200',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-[10px]',
        'md' => 'px-2.5 py-1 text-xs',
        'lg' => 'px-3 py-1.5 text-sm',
    ];

    $classes = trim("inline-flex items-center gap-1 font-medium rounded-full border {$variants[$variant]} {$sizes[$size]} $class");
    $iconHtml = $icon ? "<i data-lucide=\"$icon\" class=\"w-3 h-3\"></i>" : '';

    return "<span class=\"$classes\">{$iconHtml}{$label}</span>";
}
