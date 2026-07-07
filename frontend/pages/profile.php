<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                <p class="text-gray-500 text-sm mt-1">Manage your account settings and orders</p>
            </div>
            <a href="?page=home" class="text-sm text-primary-600 hover:text-primary-700 font-medium flex items-center gap-1">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
            </a>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 text-center">
                        <div class="w-20 h-20 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-3">
                            <span class="text-3xl font-bold text-white">JD</span>
                        </div>
                        <h3 class="text-white font-semibold">John Doe</h3>
                        <p class="text-primary-200 text-sm">john@example.com</p>
                    </div>
                    <div class="p-4 space-y-1">
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-primary-50 text-primary-700 rounded-xl text-sm font-medium">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            Profile
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            Orders
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                            Wishlist
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                            Addresses
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                            Payment Methods
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="settings" class="w-4 h-4"></i>
                            Settings
                        </a>
                        <hr class="my-2 border-gray-100">
                        <a href="?page=login" class="flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Sign Out
                        </a>
                    </div>
                </div>
            </aside>

            <div class="lg:col-span-3 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-6">Personal Information</h2>
                    <form class="space-y-4" onsubmit="event.preventDefault(); Helpers.showToast('Profile updated successfully!', 'success');">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">First Name</label>
                                <input type="text" value="John" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" value="Doe" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" value="john@example.com" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="tel" value="+1 (555) 123-4567" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
                        </div>
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-medium rounded-xl shadow-sm hover:shadow-md transition-all text-sm">
                            Save Changes
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
                        <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
                    </div>
                    <div class="space-y-4">
                        <?php
                        $orders = [
                            ['id' => '#ORD-2024-3847', 'date' => 'Dec 15, 2024', 'status' => 'Delivered', 'total' => '$139.98', 'items' => 3, 'color' => 'bg-secondary-50 text-secondary-700'],
                            ['id' => '#ORD-2024-3846', 'date' => 'Dec 10, 2024', 'status' => 'Shipped', 'total' => '$79.99', 'items' => 1, 'color' => 'bg-blue-50 text-blue-700'],
                            ['id' => '#ORD-2024-3845', 'date' => 'Dec 5, 2024', 'status' => 'Processing', 'total' => '$249.99', 'items' => 2, 'color' => 'bg-amber-50 text-amber-700'],
                        ];
                        foreach ($orders as $order):
                        ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-primary-50 to-emerald-50 rounded-xl flex items-center justify-center">
                                    <i data-lucide="package" class="w-6 h-6 text-primary-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900"><?= $order['id'] ?></p>
                                    <p class="text-xs text-gray-500"><?= $order['date'] ?> &middot; <?= $order['items'] ?> items</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium <?= $order['color'] ?>"><?= $order['status'] ?></span>
                                <p class="text-sm font-semibold text-gray-900 mt-1"><?= $order['total'] ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
