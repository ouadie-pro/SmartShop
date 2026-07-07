<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>
            <div class="step-indicator">
                <div class="step active">
                    <div class="step-circle active">1</div>
                    <span class="text-xs font-medium text-primary-600 mt-2">Shipping</span>
                    <div class="step-line"></div>
                </div>
                <div class="step">
                    <div class="step-circle inactive">2</div>
                    <span class="text-xs font-medium text-gray-400 mt-2">Payment</span>
                    <div class="step-line"></div>
                </div>
                <div class="step">
                    <div class="step-circle inactive">3</div>
                    <span class="text-xs font-medium text-gray-400 mt-2">Review</span>
                    <div class="step-line"></div>
                </div>
                <div class="step">
                    <div class="step-circle inactive">4</div>
                    <span class="text-xs font-medium text-gray-400 mt-2">Confirm</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-5 gap-8">
            <div class="lg:col-span-3 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-6">Shipping Information</h2>
                    <form class="space-y-4" onsubmit="event.preventDefault(); Helpers.showToast('Demo: This is a frontend prototype', 'info');">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                                <input type="text" value="John" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" value="Doe" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" value="john@example.com" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Phone Number <span class="text-red-500">*</span></label>
                            <input type="tel" value="+1 (555) 123-4567" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Address <span class="text-red-500">*</span></label>
                            <input type="text" value="123 Main Street" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Apartment, Suite, etc. (optional)</label>
                            <input type="text" placeholder="Apt 4B" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">City <span class="text-red-500">*</span></label>
                                <input type="text" value="New York" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">State <span class="text-red-500">*</span></label>
                                <select class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                                    <option>NY</option>
                                    <option>CA</option>
                                    <option>TX</option>
                                    <option>FL</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">ZIP Code <span class="text-red-500">*</span></label>
                                <input type="text" value="10001" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-2">
                            <input type="checkbox" id="save-address" checked class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <label for="save-address" class="text-sm text-gray-600">Save this address for future orders</label>
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all mt-4">
                            Continue to Payment
                            <i data-lucide="arrow-right" class="w-4 h-4 inline ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                    <div class="space-y-3 mb-4" id="checkout-items">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-50 to-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="headphones" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">Wireless Headphones Pro</p>
                                <p class="text-xs text-gray-500">Qty: 1</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">$79.99</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-secondary-50 to-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i data-lucide="speaker" class="w-6 h-6 text-secondary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">Bluetooth Speaker</p>
                                <p class="text-xs text-gray-500">Qty: 1</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">$59.99</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">$139.98</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium text-emerald-600">FREE</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax (8%)</span>
                            <span class="font-medium text-gray-900">$11.20</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <div class="flex justify-between">
                            <span class="text-base font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-gray-900">$151.18</span>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-400">
                        <i data-lucide="lock" class="w-3 h-3"></i>
                        <span>SSL Secure Connection</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
