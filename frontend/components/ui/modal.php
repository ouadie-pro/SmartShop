<?php
function renderModal($attrs = []) {
    $id = $attrs['id'] ?? 'modal';
    $title = $attrs['title'] ?? 'Modal';
    $size = $attrs['size'] ?? 'md';
    $showClose = $attrs['showClose'] ?? true;

    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        'full' => 'max-w-full mx-4',
    ];

    $html = '<div id="' . htmlspecialchars($id) . '" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog">';
    $html .= '<div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity modal-backdrop"></div>';
    $html .= '<div class="relative bg-white rounded-2xl shadow-elevated w-full ' . $sizes[$size] . ' max-h-[90vh] overflow-y-auto transform transition-all modal-content">';

    if ($title || $showClose) {
        $html .= '<div class="flex items-center justify-between p-6 border-b border-gray-100">';
        if ($title) {
            $html .= '<h3 class="text-lg font-semibold text-gray-900">' . htmlspecialchars($title) . '</h3>';
        }
        if ($showClose) {
            $html .= '<button class="modal-close p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">';
            $html .= '<i data-lucide="x" class="w-5 h-5"></i>';
            $html .= '</button>';
        }
        $html .= '</div>';
    }

    $html .= '<div class="p-6 modal-body"></div>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}
