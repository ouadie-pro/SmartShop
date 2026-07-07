<div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover transition-all duration-300 hover:shadow-elevated">
    <div class="product-image-container aspect-square bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-gray-100"></div>
        <i data-lucide="<?= $icon ?? 'package' ?>" class="w-16 h-16 text-gray-300 group-hover:text-primary-400 transition-colors duration-300 relative z-10"></i>
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-20">
            <?php if (!empty($badge)): ?>
                <?php if ($badge === 'new'): ?>
                    <span class="badge-new">New</span>
                <?php elseif ($badge === 'sale'): ?>
                    <span class="badge-sale">-<?= $discount ?? '20' ?>%</span>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($aiRecommended)): ?>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gradient-to-r from-secondary-500 to-secondary-600 text-white text-[10px] font-bold rounded-full shadow-sm">
                    <i data-lucide="sparkles" class="w-2.5 h-2.5"></i> AI Pick
                </span>
            <?php endif; ?>
        </div>
        <button class="btn-favorite absolute top-3 right-3 z-20 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm hover:bg-white hover:shadow-md transition-all opacity-0 group-hover:opacity-100"
                onclick="event.stopPropagation()"
                aria-label="Add to favorites"
                type="button">
            <i data-lucide="heart" class="w-4 h-4 text-gray-400 hover:text-red-400 transition-colors"></i>
        </button>
        <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        <button class="btn-add-to-cart absolute bottom-3 left-3 right-3 z-20 bg-white/95 backdrop-blur-sm text-gray-900 py-2.5 rounded-xl text-sm font-medium opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-lg hover:bg-primary-600 hover:text-white"
                data-id="<?= $id ?? '' ?>"
                data-name="<?= htmlspecialchars($name ?? 'Product') ?>"
                data-price="<?= $price ?? 0 ?>"
                data-icon="<?= $icon ?? 'package' ?>">
            <i data-lucide="shopping-cart" class="w-4 h-4 inline mr-1.5"></i> Add to Cart
        </button>
    </div>
    <div class="p-4">
        <?php if (!empty($category)): ?>
        <p class="text-xs text-primary-600 font-medium mb-1"><?= htmlspecialchars($category) ?></p>
        <?php endif; ?>
        <h3 class="font-semibold text-gray-900 text-sm leading-tight mb-1.5 group-hover:text-primary-600 transition-colors line-clamp-2">
            <?= htmlspecialchars($name ?? 'Product Name') ?>
        </h3>
        <?php if (!empty($description)): ?>
        <p class="text-xs text-gray-500 mb-3 line-clamp-2"><?= htmlspecialchars($description) ?></p>
        <?php endif; ?>
        <div class="flex items-center gap-1 mb-2.5">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <i data-lucide="star" class="w-3 h-3 <?= $i < ($rating ?? 4) ? 'text-amber-400 fill-current' : 'text-gray-200' ?>"></i>
            <?php endfor; ?>
            <span class="text-xs text-gray-400 ml-1">(<?= $reviews ?? rand(10, 500) ?>)</span>
        </div>
        <div class="flex items-center justify-between">
            <div class="flex items-baseline gap-1.5">
                <span class="text-lg font-bold text-gray-900"><?= Helpers::formatCurrency($price ?? 0) ?></span>
                <?php if (!empty($oldPrice)): ?>
                    <span class="text-sm text-gray-400 line-through"><?= Helpers::formatCurrency($oldPrice) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
if (!class_exists('Helpers')) {
    class Helpers {
        public static function formatCurrency($amount) {
            return '$' . number_format($amount, 2);
        }
    }
}
?>