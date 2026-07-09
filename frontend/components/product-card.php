<?php
if (!class_exists('Helpers')) {
    class Helpers {
        public static function formatCurrency($amount) {
            return '$' . number_format($amount, 2);
        }
    }
}
?>
<div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover">
    <div class="product-image-container aspect-square bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center relative">
        <i data-lucide="<?= $icon ?? 'package' ?>" class="w-16 h-16 text-gray-300 group-hover:text-primary-400 transition-colors"></i>
        <?php if (!empty($badge)): ?>
            <?php if ($badge === 'new'): ?>
                <span class="badge-new">New</span>
            <?php elseif ($badge === 'sale'): ?>
                <span class="badge-sale">-<?= $discount ?? '20' ?>%</span>
            <?php endif; ?>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <button class="btn-add-to-cart absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-sm text-gray-900 py-2.5 rounded-xl text-sm font-medium opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all shadow-lg hover:bg-primary-600 hover:text-white"
                data-id="<?= $id ?? '' ?>"
                data-name="<?= htmlspecialchars($name ?? 'Product') ?>"
                data-price="<?= $price ?? 0 ?>"
                data-icon="<?= $icon ?? 'package' ?>">
            <i data-lucide="shopping-cart" class="w-4 h-4 inline mr-1.5"></i> Add to Cart
        </button>
    </div>
    <div class="p-4">
        <div class="flex items-center gap-1.5 mb-1.5">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <i data-lucide="star" class="w-3.5 h-3.5 <?= $i < ($rating ?? 4) ? 'rating-star fill-current' : 'rating-star empty' ?>"></i>
            <?php endfor; ?>
            <span class="text-xs text-gray-400">(<?= $reviews ?? rand(10, 500) ?>)</span>
        </div>
        <h3 class="font-semibold text-gray-900 text-sm leading-tight mb-1 group-hover:text-primary-600 transition-colors">
            <?= htmlspecialchars($name ?? 'Product Name') ?>
        </h3>
        <?php if (!empty($description)): ?>
            <p class="text-xs text-gray-500 mb-3 line-clamp-2"><?= htmlspecialchars($description) ?></p>
        <?php endif; ?>
        <div class="flex items-center justify-between">
            <div>
                <span class="price-tag text-lg"><?= Helpers::formatCurrency($price ?? 0) ?></span>
                <?php if (!empty($oldPrice)): ?>
                    <span class="text-sm text-gray-400 line-through ml-1"><?= Helpers::formatCurrency($oldPrice) ?></span>
                <?php endif; ?>
            </div>
            <i data-lucide="heart" class="w-4 h-4 text-gray-300 hover:text-red-400 cursor-pointer transition-colors"></i>
        </div>
    </div>
</div>

