<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                    <a href="?page=home" class="hover:text-primary-600 transition-colors">Home</a>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    <span class="text-gray-900 font-medium">Profile</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                <p class="text-gray-500 text-sm mt-1">Manage your account, orders, and preferences</p>
            </div>
            <a href="?page=home" class="inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors mt-4 sm:mt-0">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
            </a>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-secondary-400 rounded-full blur-3xl"></div>
                        </div>
                        <div class="relative">
                            <div class="w-20 h-20 mx-auto bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3 ring-2 ring-white/30">
                                <span class="text-3xl font-bold text-white">JD</span>
                            </div>
                            <h3 class="text-white font-semibold text-lg">John Doe</h3>
                            <p class="text-primary-200 text-sm">john@example.com</p>
                            <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-full text-[10px] font-medium text-white">
                                <i data-lucide="shield-check" class="w-3 h-3"></i>
                                Verified Account
                            </span>
                        </div>
                    </div>
                    <div class="p-3 space-y-0.5">
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-primary-50 text-primary-700 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            Profile
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            Orders
                            <span class="ml-auto bg-primary-100 text-primary-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">3</span>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl text-sm font-medium transition-colors">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                            Wishlist
                            <span class="ml-auto bg-gray-100 text-gray-600 text-[10px] font-bold px-1.5 py-0.5 rounded-full">5</span>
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
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            Notifications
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
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Personal Information</h2>
                            <p class="text-xs text-gray-500">Update your personal details</p>
                        </div>
                    </div>
                    <form class="space-y-4" onsubmit="event.preventDefault(); Helpers.showToast('Profile updated successfully!', 'success');">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">First Name</label>
                                <div class="relative">
                                    <i data-lucide="user" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                    <input type="text" value="John"
                                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" value="Doe"
                                       class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Email Address</label>
                            <div class="relative">
                                <i data-lucide="mail" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                <input type="email" value="john@example.com"
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                                <input type="tel" value="+1 (555) 123-4567"
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-medium rounded-xl shadow-sm hover:shadow-md transition-all text-sm">
                                <i data-lucide="check" class="w-4 h-4 inline mr-1.5"></i>
                                Save Changes
                            </button>
                            <button type="reset" class="px-6 py-2.5 border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-all text-sm">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-secondary-50 rounded-xl flex items-center justify-center">
                                <i data-lucide="package" class="w-5 h-5 text-secondary-600"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Order History</h2>
                                <p class="text-xs text-gray-500">Your recent purchases</p>
                            </div>
                        </div>
                        <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors">View All</a>
                    </div>
                    <div class="space-y-3">
                        <?php
                        $orders = [
                            ['id' => '#ORD-2024-3847', 'date' => 'Dec 15, 2024', 'status' => 'Delivered', 'total' => 139.98, 'items' => 3, 'icon' => 'headphones', 'statusColor' => 'bg-secondary-50 text-secondary-700'],
                            ['id' => '#ORD-2024-3846', 'date' => 'Dec 10, 2024', 'status' => 'Shipped', 'total' => 79.99, 'items' => 1, 'icon' => 'watch', 'statusColor' => 'bg-blue-50 text-blue-700'],
                            ['id' => '#ORD-2024-3845', 'date' => 'Dec 5, 2024', 'status' => 'Processing', 'total' => 249.99, 'items' => 2, 'icon' => 'speaker', 'statusColor' => 'bg-amber-50 text-amber-700'],
                        ];
                        foreach ($orders as $order):
                        ?>
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100/70 transition-colors cursor-pointer group">
                            <div class="w-12 h-12 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                                <i data-lucide="<?= $order['icon'] ?>" class="w-6 h-6 text-gray-500"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900"><?= $order['id'] ?></p>
                                <p class="text-xs text-gray-500"><?= $order['date'] ?> &middot; <?= $order['items'] ?> <?= $order['items'] === 1 ? 'item' : 'items' ?></p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium <?= $order['statusColor'] ?>"><?= $order['status'] ?></span>
                                <p class="text-sm font-bold text-gray-900 mt-1">$<?= number_format($order['total'], 2) ?></p>
                            </div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 group-hover:text-gray-500 transition-colors"></i>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                            <i data-lucide="sparkles" class="w-5 h-5 text-amber-600"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">AI Recommendations</h2>
                            <p class="text-xs text-gray-500">Personalized picks based on your shopping history</p>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <?php
                        $recs = [
                            ['name' => 'Noise-Canceling Earbuds', 'price' => 149.99, 'icon' => 'ear', 'match' => 97],
                            ['name' => 'Mechanical Keyboard', 'price' => 119.99, 'icon' => 'keyboard', 'match' => 94],
                            ['name' => 'Smart Home Camera', 'price' => 44.99, 'icon' => 'camera', 'match' => 91],
                        ];
                        foreach ($recs as $rec):
                        ?>
                        <div class="group bg-gray-50 rounded-xl p-4 hover:bg-primary-50/50 transition-colors cursor-pointer border border-transparent hover:border-primary-100">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i data-lucide="<?= $rec['icon'] ?>" class="w-5 h-5 text-amber-600"></i>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gradient-to-r from-secondary-500 to-secondary-600 text-white text-[10px] font-bold rounded-full shadow-sm">
                                    <i data-lucide="sparkles" class="w-2.5 h-2.5"></i>
                                    <?= $rec['match'] ?>% Match
                                </span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-1"><?= $rec['name'] ?></h4>
                            <p class="text-sm font-bold text-gray-900">$<?= number_format($rec['price'], 2) ?></p>
                            <button class="mt-3 w-full py-2 bg-white border border-gray-200 rounded-xl text-xs font-medium text-gray-700 hover:bg-primary-600 hover:text-white hover:border-primary-600 transition-all">
                                <i data-lucide="shopping-cart" class="w-3.5 h-3.5 inline mr-1"></i>
                                Add to Cart
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                        <a href="?page=shop" class="text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors inline-flex items-center gap-1.5">
                            Browse all recommendations
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>