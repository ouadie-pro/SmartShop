<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="?page=home" class="hover:text-primary-600 transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <a href="?page=cart" class="hover:text-primary-600 transition-colors">Cart</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-gray-900 font-medium">Checkout</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
            <div class="flex items-center gap-0 mt-6 overflow-x-auto pb-1 scrollbar-none">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center shadow-sm">
                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-primary-600">Cart</span>
                </div>
                <div class="w-8 sm:w-12 h-px bg-primary-600 mx-1 sm:mx-2 flex-shrink-0"></div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center shadow-sm">
                        <span class="text-xs sm:text-sm font-bold text-white">1</span>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-primary-600">Shipping</span>
                </div>
                <div class="w-8 sm:w-12 h-px bg-gray-200 mx-1 sm:mx-2 flex-shrink-0"></div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gray-200 rounded-full flex items-center justify-center">
                        <span class="text-xs sm:text-sm font-bold text-gray-400">2</span>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-gray-400">Payment</span>
                </div>
                <div class="w-8 sm:w-12 h-px bg-gray-200 mx-1 sm:mx-2 flex-shrink-0"></div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gray-200 rounded-full flex items-center justify-center">
                        <span class="text-xs sm:text-sm font-bold text-gray-400">3</span>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-gray-400">Confirm</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-5 gap-8">
            <div class="lg:col-span-3 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Customer Information</h2>
                            <p class="text-xs text-gray-500">Personal details for this order</p>
                        </div>
                    </div>
                    <form class="space-y-4" onsubmit="event.preventDefault(); alert('Demo: This is a frontend prototype.');">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                                <input type="text" value="John" placeholder="John"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" value="Doe" placeholder="Doe"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="mail" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                <input type="email" value="john.doe@example.com" placeholder="john@example.com"
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Phone Number <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                <input type="tel" value="+1 (555) 123-4567" placeholder="+1 (555) 000-0000"
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-secondary-50 rounded-xl flex items-center justify-center">
                            <i data-lucide="map-pin" class="w-5 h-5 text-secondary-600"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Shipping Address</h2>
                            <p class="text-xs text-gray-500">Where should we deliver your order?</p>
                        </div>
                    </div>
                    <form class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Street Address <span class="text-red-500">*</span></label>
                            <input type="text" value="123 Main Street" placeholder="123 Main Street"
                                   class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Apartment, Suite, etc. <span class="text-gray-400">(optional)</span></label>
                            <input type="text" placeholder="Apt 4B"
                                   class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                        </div>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">City <span class="text-red-500">*</span></label>
                                <input type="text" value="New York" placeholder="City"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">State <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none appearance-none cursor-pointer">
                                        <option>New York</option>
                                        <option>California</option>
                                        <option>Texas</option>
                                        <option>Florida</option>
                                        <option>Illinois</option>
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">ZIP Code <span class="text-red-500">*</span></label>
                                <input type="text" value="10001" placeholder="10001"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-2">
                            <input type="checkbox" id="save-address" checked
                                   class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <label for="save-address" class="text-sm text-gray-600 cursor-pointer">Save this address for future orders</label>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                            <i data-lucide="credit-card" class="w-5 h-5 text-amber-600"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Payment Method</h2>
                            <p class="text-xs text-gray-500">Choose your preferred payment option</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center gap-4 p-4 border-2 border-primary-500 bg-primary-50/50 rounded-xl cursor-pointer transition-all">
                            <input type="radio" name="payment" checked
                                   class="w-4 h-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                            <div class="w-10 h-7 bg-gradient-to-br from-blue-600 to-blue-800 rounded flex items-center justify-center flex-shrink-0">
                                <span class="text-[9px] font-bold text-white">VISA</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Credit / Debit Card</p>
                                <p class="text-xs text-gray-500">Pay securely with your card</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all">
                            <input type="radio" name="payment"
                                   class="w-4 h-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                            <div class="w-10 h-7 bg-gradient-to-br from-sky-500 to-sky-700 rounded flex items-center justify-center flex-shrink-0">
                                <span class="text-[9px] font-bold text-white">PP</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">PayPal</p>
                                <p class="text-xs text-gray-500">Fast & secure online payments</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all">
                            <input type="radio" name="payment"
                                   class="w-4 h-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                            <div class="w-10 h-7 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded flex items-center justify-center flex-shrink-0">
                                <span class="text-[9px] font-bold text-white">$$</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Cash on Delivery</p>
                                <p class="text-xs text-gray-500">Pay when you receive your order</p>
                            </div>
                        </label>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Card Number</label>
                                <div class="relative">
                                    <i data-lucide="credit-card" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                    <input type="text" value="4242 4242 4242 4242" placeholder="0000 0000 0000 0000"
                                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Cardholder Name</label>
                                <input type="text" value="John Doe" placeholder="John Doe"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
                                <input type="text" value="12/28" placeholder="MM/YY"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">CVC</label>
                                <div class="relative">
                                    <input type="text" value="123" placeholder="123"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                                    <i data-lucide="lock" class="absolute right-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-between items-center">
                    <a href="?page=cart" class="text-sm text-gray-500 hover:text-gray-700 font-medium flex items-center gap-1.5 transition-colors">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i> Return to Cart
                    </a>
                    <button onclick="event.preventDefault(); alert('Demo: This is a frontend prototype. Order placed successfully!');"
                            class="w-full sm:w-auto px-10 py-3.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all">
                        <i data-lucide="check" class="w-4 h-4 inline mr-2"></i> Place Order
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="w-5 h-5 text-primary-600"></i>
                        Order Summary
                    </h3>
                    <div class="space-y-4 mb-6" id="checkout-items">
                        <?php
                        $checkoutItems = [
                            ['name' => 'Wireless Headphones Pro', 'icon' => 'headphones', 'price' => 79.99, 'qty' => 1],
                            ['name' => 'Bluetooth Speaker Boom', 'icon' => 'speaker', 'price' => 59.99, 'qty' => 2],
                            ['name' => 'USB-C Hub 7-in-1', 'icon' => 'usb', 'price' => 34.99, 'qty' => 1],
                        ];
                        foreach ($checkoutItems as $item):
                        ?>
                        <div class="flex items-center gap-3 pb-4 border-b border-gray-50 last:border-b-0 last:pb-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 relative">
                                <i data-lucide="<?= $item['icon'] ?>" class="w-6 h-6 text-gray-400"></i>
                                <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-gray-900 text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?= $item['qty'] ?></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate"><?= $item['name'] ?></p>
                                <p class="text-xs text-gray-500">Qty: <?= $item['qty'] ?></p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900"><?= Helpers::formatCurrency($item['price'] * $item['qty']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t border-gray-100 pt-4 space-y-3">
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
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Discount</span>
                            <span class="font-medium text-emerald-600">-$10.00</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-base font-semibold text-gray-900">Total</span>
                            <div class="text-right">
                                <span class="text-xl font-bold text-gray-900">$243.76</span>
                                <p class="text-xs text-gray-400">Including all taxes & fees</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="bg-emerald-50 rounded-xl p-3 flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                            <p class="text-xs text-emerald-700">Your payment information is encrypted and secure. We never store your full card details.</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-between text-xs text-gray-400">
                            <span>Estimated delivery: <span class="font-medium text-gray-600">Dec 24-28</span></span>
                            <i data-lucide="package" class="w-4 h-4"></i>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-center gap-3">
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">VISA</span>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">MC</span>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">AMEX</span>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">PP</span>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">APL</span>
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