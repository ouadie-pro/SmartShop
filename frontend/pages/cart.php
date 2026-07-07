<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                    <a href="?page=home" class="hover:text-primary-600 transition-colors">Home</a>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    <span class="text-gray-900 font-medium">Cart</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
                <p class="text-gray-500 text-sm mt-1" id="cart-count-display">3 items in your cart</p>
            </div>
            <a href="?page=shop" class="inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors mt-4 sm:mt-0">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Continue Shopping
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                <div id="cart-items" class="space-y-4">
                    <?php
                    $cartItems = [
                        ['id' => 'wireless_headphones_pro', 'name' => 'Wireless Headphones Pro', 'price' => 79.99, 'oldPrice' => 129.99, 'icon' => 'headphones', 'qty' => 1, 'color' => 'Matte Black'],
                        ['id' => 'bluetooth_speaker_boom', 'name' => 'Bluetooth Speaker Boom', 'price' => 59.99, 'oldPrice' => 89.99, 'icon' => 'speaker', 'qty' => 2, 'color' => 'Ocean Blue'],
                        ['id' => 'usb_c_hub', 'name' => 'USB-C Hub 7-in-1', 'price' => 34.99, 'icon' => 'usb', 'qty' => 1],
                    ];
                    foreach ($cartItems as $item):
                        $itemTotal = $item['price'] * $item['qty'];
                    ?>
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-soft p-4 sm:p-6 transition-all duration-200 hover:shadow-elevated">
                        <div class="flex gap-4 sm:gap-6">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i data-lucide="<?= $item['icon'] ?>" class="w-10 h-10 sm:w-12 sm:h-12 text-gray-300 group-hover:text-primary-400 transition-colors"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <a href="?page=product" class="font-semibold text-gray-900 text-sm sm:text-base hover:text-primary-600 transition-colors line-clamp-1">
                                            <?= $item['name'] ?>
                                        </a>
                                        <?php if (!empty($item['color'])): ?>
                                        <p class="text-xs text-gray-400 mt-0.5">Color: <?= $item['color'] ?></p>
                                        <?php endif; ?>
                                        <div class="flex items-baseline gap-2 mt-1">
                                            <span class="text-sm sm:text-base font-bold text-gray-900"><?= Helpers::formatCurrency($item['price']) ?></span>
                                            <?php if (!empty($item['oldPrice'])): ?>
                                            <span class="text-xs sm:text-sm text-gray-400 line-through"><?= Helpers::formatCurrency($item['oldPrice']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <p class="text-sm sm:text-base font-bold text-gray-900 hidden sm:block"><?= Helpers::formatCurrency($itemTotal) ?></p>
                                </div>
                                <div class="flex items-center justify-between mt-4">
                                    <div class="flex items-center gap-1.5 border border-gray-200 rounded-xl p-1">
                                        <button type="button" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all" onclick="this.parentNode.querySelector('.qty-val').textContent = Math.max(1, parseInt(this.parentNode.querySelector('.qty-val').textContent) - 1)" aria-label="Decrease quantity">
                                            <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <span class="qty-val w-8 text-center text-sm font-semibold text-gray-900"><?= $item['qty'] ?></span>
                                        <button type="button" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all" onclick="this.parentNode.querySelector('.qty-val').textContent = parseInt(this.parentNode.querySelector('.qty-val').textContent) + 1" aria-label="Increase quantity">
                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="p-2 text-gray-300 hover:text-red-400 hover:bg-red-50 rounded-lg transition-all" aria-label="Add to wishlist">
                                            <i data-lucide="heart" class="w-4 h-4"></i>
                                        </button>
                                        <button type="button" class="p-2 text-gray-300 hover:text-red-400 hover:bg-red-50 rounded-lg transition-all" aria-label="Remove item">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-sm font-bold text-gray-900 sm:hidden mt-3"><?= Helpers::formatCurrency($itemTotal) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 relative">
                            <i data-lucide="tag" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                            <input type="text" placeholder="Enter coupon code" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                        </div>
                        <button class="px-6 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-gray-800 transition-all whitespace-nowrap">
                            Apply Coupon
                        </button>
                    </div>
                    <div class="flex items-center gap-2 mt-3 text-xs text-gray-400">
                        <i data-lucide="info" class="w-3 h-3"></i>
                        <span>Try code <span class="font-medium text-gray-600">WELCOME10</span> for 10% off</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Summary</h3>
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">$234.96</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="flex items-center gap-1 font-medium text-emerald-600">
                                <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                FREE
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax (8%)</span>
                            <span class="font-medium text-gray-900">$18.80</span>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-3 flex items-start gap-2">
                            <i data-lucide="info" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"></i>
                            <p class="text-xs text-amber-700">
                                You saved <span class="font-semibold">$59.99</span> with today's deals!
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-base font-semibold text-gray-900">Total</span>
                            <div class="text-right">
                                <span class="text-xl font-bold text-gray-900">$253.76</span>
                                <p class="text-xs text-gray-400">Including all taxes</p>
                            </div>
                        </div>
                    </div>
                    <a href="?page=checkout" class="block w-full py-3.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold text-center rounded-xl shadow-sm hover:shadow-md transition-all">
                        <i data-lucide="lock" class="w-4 h-4 inline mr-2"></i> Proceed to Checkout
                    </a>
                    <div class="flex items-center justify-center gap-4 mt-4 text-xs text-gray-400">
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                            <span>Secure</span>
                        </div>
                        <span class="text-gray-200">|</span>
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                            <span>SSL Encrypted</span>
                        </div>
                        <span class="text-gray-200">|</span>
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            <span>30-Day Returns</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center gap-3">
                            <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">VISA</span>
                            <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">MC</span>
                            <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">AMEX</span>
                            <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">PP</span>
                        </div>
                    </div>
                </div>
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