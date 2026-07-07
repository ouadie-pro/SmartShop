<?php
function renderInput($attrs = []) {
    $type = $attrs['type'] ?? 'text';
    $name = $attrs['name'] ?? '';
    $id = $attrs['id'] ?? $name;
    $label = $attrs['label'] ?? '';
    $placeholder = $attrs['placeholder'] ?? '';
    $value = $attrs['value'] ?? '';
    $required = $attrs['required'] ?? false;
    $icon = $attrs['icon'] ?? null;
    $error = $attrs['error'] ?? '';
    $class = $attrs['class'] ?? '';
    $attributes = $attrs['attributes'] ?? '';

    $html = '<div class="space-y-1.5">';

    if ($label) {
        $html .= '<label for="' . htmlspecialchars($id) . '" class="block text-sm font-medium text-gray-700">';
        $html .= htmlspecialchars($label);
        if ($required) $html .= ' <span class="text-red-500">*</span>';
        $html .= '</label>';
    }

    $html .= '<div class="relative">';

    if ($icon) {
        $html .= '<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">';
        $html .= '<i data-lucide="' . htmlspecialchars($icon) . '" class="w-5 h-5 text-gray-400"></i>';
        $html .= '</div>';
    }

    $pl = $icon ? 'pl-10' : 'pl-4';
    $border = $error ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100';

    $html .= '<input type="' . htmlspecialchars($type) . '" ';
    $html .= 'id="' . htmlspecialchars($id) . '" ';
    $html .= 'name="' . htmlspecialchars($name) . '" ';
    $html .= 'value="' . htmlspecialchars($value) . '" ';
    $html .= 'placeholder="' . htmlspecialchars($placeholder) . '" ';
    $html .= 'class="w-full ' . $pl . ' pr-4 py-2.5 bg-white border ' . $border . ' rounded-xl text-sm transition-all focus:bg-white focus:ring-2 ' . $class . '" ';
    if ($required) $html .= 'required ';
    $html .= $attributes . '>';

    $html .= '</div>';

    if ($error) {
        $html .= '<p class="text-xs text-red-500 mt-1">' . htmlspecialchars($error) . '</p>';
    }

    $html .= '</div>';

    return $html;
}
