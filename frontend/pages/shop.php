<div class="bg-gray-50 min-h-screen">
    <div class="gradient-primary py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-white mb-2">Our Products</h1>
                    <p class="text-primary-200 text-sm">Showing 12 of 2,847 products</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <select class="appearance-none bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm rounded-xl px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-white/30">
                            <option class="text-gray-900">Sort by: Featured</option>
                            <option class="text-gray-900">Price: Low to High</option>
                            <option class="text-gray-900">Price: High to Low</option>
                            <option class="text-gray-900">Newest First</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60 pointer-events-none"></i>
                    </div>
                    <div class="flex items-center gap-1 bg-white/10 backdrop-blur-sm rounded-xl p-1">
                        <button class="p-2 bg-white/20 text-white rounded-lg">
                            <i data-lucide="grid-3x3" class="w-4 h-4"></i>
                        </button>
                        <button class="p-2 text-white/60 hover:text-white rounded-lg">
                            <i data-lucide="list" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
        <div class="grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-semibold text-gray-900">Filters</h3>
                        <button class="text-sm text-primary-600 hover:text-primary-700 font-medium">Reset</button>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Category</h4>
                        <div class="space-y-2">
                            <?php
                            $categories = ['All Products', 'Electronics', 'Fashion', 'Home & Living', 'Sports', 'Beauty', 'Books', 'Automotive'];
                            foreach ($categories as $cat):
                            ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors"><?= $cat ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Price Range</h4>
                        <div class="space-y-2">
                            <?php
                            $ranges = ['Under $25', '$25 - $50', '$50 - $100', '$100 - $250', '$250 - $500', 'Over $500'];
                            foreach ($ranges as $range):
                            ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" name="price" class="w-4 h-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors"><?= $range ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Rating</h4>
                        <div class="space-y-2">
                            <?php for ($i = 4; $i >= 2; $i--): ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="flex items-center gap-1 text-sm text-gray-600 group-hover:text-gray-900 transition-colors">
                                    <?php for ($j = 0; $j < 5; $j++): ?>
                                        <i data-lucide="star" class="w-3 h-3 <?= $j < $i ? 'text-amber-400 fill-current' : 'text-gray-200' ?>"></i>
                                    <?php endfor; ?>
                                    & up
                                </span>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <button class="w-full py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white text-sm font-medium rounded-xl hover:shadow-md transition-all">
                        Apply Filters
                    </button>
                </div>
            </aside>

            <div class="lg:col-span-3">
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                    <a href="?page=home" class="hover:text-primary-600">Home</a>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    <span class="text-gray-900 font-medium">Shop</span>
                </div>

                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <?php
                    $shopProducts = [
                        ['name' => 'Wireless Headphones Pro', 'price' => 79.99, 'oldPrice' => 129.99, 'icon' => 'headphones', 'rating' => 5, 'badge' => 'sale', 'discount' => 38, 'desc' => 'Premium noise-canceling wireless headphones with 30h battery life.'],
                        ['name' => 'Smart Watch Ultra', 'price' => 249.99, 'icon' => 'watch', 'rating' => 4, 'badge' => 'new', 'desc' => 'Advanced fitness tracking with GPS and heart rate monitor.'],
                        ['name' => 'Minimalist Laptop Stand', 'price' => 39.99, 'icon' => 'monitor', 'rating' => 4, 'desc' => 'Ergonomic aluminum stand compatible with all laptops.'],
                        ['name' => 'Bluetooth Speaker Boom', 'price' => 59.99, 'oldPrice' => 89.99, 'icon' => 'speaker', 'rating' => 4, 'badge' => 'sale', 'discount' => 33, 'desc' => 'Portable waterproof speaker with 360° surround sound.'],
                        ['name' => 'USB-C Hub 7-in-1', 'price' => 34.99, 'icon' => 'usb', 'rating' => 4, 'desc' => 'Multi-port adapter with 4K HDMI, SD card reader and more.'],
                        ['name' => 'Ergonomic Mouse Pad', 'price' => 24.99, 'icon' => 'mouse', 'rating' => 5, 'badge' => 'new', 'desc' => 'Memory foam wrist rest with smooth silk surface.'],
                        ['name' => 'Smart LED Desk Lamp', 'price' => 89.99, 'oldPrice' => 119.99, 'icon' => 'lamp', 'rating' => 4, 'badge' => 'sale', 'discount' => 25, 'desc' => 'Adjustable brightness with wireless charging base.'],
                        ['name' => 'Noise-Canceling Earbuds', 'price' => 149.99, 'icon' => 'ear', 'rating' => 5, 'desc' => 'True wireless earbuds with active noise cancellation.'],
                        ['name' => 'Premium Backpack', 'price' => 69.99, 'icon' => 'backpack', 'rating' => 4, 'desc' => 'Water-resistant laptop backpack with USB charging port.'],
                        ['name' => 'Mechanical Keyboard', 'price' => 119.99, 'oldPrice' => 159.99, 'icon' => 'keyboard', 'rating' => 4, 'badge' => 'sale', 'discount' => 25, 'desc' => 'RGB mechanical keyboard with Cherry MX switches.'],
                        ['name' => 'Smart Home Camera', 'price' => 44.99, 'icon' => 'camera', 'rating' => 4, 'badge' => 'new', 'desc' => '1080p security camera with night vision and AI detection.'],
                        ['name' => 'Wireless Charger Pad', 'price' => 29.99, 'icon' => 'smartphone', 'rating' => 5, 'desc' => 'Fast wireless charger compatible with all Qi devices.'],
                    ];
                    foreach ($shopProducts as $product):
                        $id = 'prod_' . strtolower(str_replace([' ', "'", '-'], '_', $product['name']));
                    ?>
                    <div data-animate="animate-fade-in">
                        <?php
                        $icon = $product['icon'];
                        $name = $product['name'];
                        $price = $product['price'];
                        $oldPrice = $product['oldPrice'] ?? null;
                        $rating = $product['rating'];
                        $badge = $product['badge'] ?? null;
                        $discount = $product['discount'] ?? null;
                        $description = $product['desc'] ?? '';
                        include 'components/product-card.php';
                        ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-10 flex items-center justify-center gap-2">
                    <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    </button>
                    <button class="px-4 py-2 bg-primary-600 text-white rounded-xl text-sm font-medium">1</button>
                    <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">2</button>
                    <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">3</button>
                    <span class="px-2 text-gray-400">...</span>
                    <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">12</button>
                    <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
