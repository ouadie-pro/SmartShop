<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
                <p class="text-gray-500 text-sm mt-1" id="cart-count-display">0 items in your cart</p>
            </div>
            <a href="?page=shop" class="text-sm text-primary-600 hover:text-primary-700 font-medium flex items-center gap-1">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Continue Shopping
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                <div id="cart-empty" class="hidden bg-white rounded-2xl border border-gray-100 p-12 text-center">
                    <i data-lucide="shopping-bag" class="w-16 h-16 text-gray-200 mx-auto mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                    <p class="text-gray-500 text-sm mb-6">Looks like you haven't added anything yet.</p>
                    <a href="?page=shop" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-xl hover:shadow-md transition-all">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i> Start Shopping
                    </a>
                </div>
                <div id="cart-items" class="space-y-4"></div>
            </div>

            <div id="cart-summary" class="hidden">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Summary</h3>
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900" id="subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium text-gray-900" id="shipping">$9.99</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax (8%)</span>
                            <span class="font-medium text-gray-900" id="tax">$0.00</span>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-3 flex items-start gap-2">
                            <i data-lucide="info" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"></i>
                            <p class="text-xs text-amber-700">Add <span class="font-semibold" id="free-shipping-remaining">$100.00</span> more for free shipping!</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-base font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-gray-900" id="total">$0.00</span>
                        </div>
                    </div>
                    <a href="?page=checkout" class="block w-full py-3.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold text-center rounded-xl shadow-sm hover:shadow-md transition-all">
                        <i data-lucide="lock" class="w-4 h-4 inline mr-2"></i> Proceed to Checkout
                    </a>
                    <div class="flex items-center justify-center gap-3 mt-4 text-xs text-gray-400">
                        <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                        <span>Secure checkout</span>
                        <span class="text-gray-300">|</span>
                        <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                        <span>SSL encrypted</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const countDisplay = document.getElementById('cart-count-display');
    const freeShippingRemaining = document.getElementById('free-shipping-remaining');
    const cart = Helpers.getCart();

    if (countDisplay) {
        const count = cart.reduce((s, i) => s + i.quantity, 0);
        countDisplay.textContent = count + ' ' + (count === 1 ? 'item' : 'items') + ' in your cart';
    }

    if (freeShippingRemaining) {
        const total = Helpers.getCartTotal();
        const remaining = Math.max(0, 100 - total);
        freeShippingRemaining.textContent = Helpers.formatCurrency(remaining);
    }
});
</script>
