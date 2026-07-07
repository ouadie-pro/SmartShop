<div class="bg-gray-50 min-h-screen">
    <div class="gradient-primary py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-white/60 mb-2">
                        <a href="?page=home" class="hover:text-white transition-colors">Home</a>
                        <i data-lucide="chevron-right" class="w-3 h-3"></i>
                        <span class="text-white/80 font-medium">Shop</span>
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-white mb-2">Our Products</h1>
                    <p class="text-primary-200 text-sm">Showing <span class="font-medium text-white">12</span> of <span class="font-medium text-white">2,847</span> products</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <select class="appearance-none bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm rounded-xl px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-white/30 cursor-pointer">
                            <option class="text-gray-900">Sort by: Featured</option>
                            <option class="text-gray-900">Price: Low to High</option>
                            <option class="text-gray-900">Price: High to Low</option>
                            <option class="text-gray-900">Newest First</option>
                            <option class="text-gray-900">Top Rated</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60 pointer-events-none"></i>
                    </div>
                    <div class="flex items-center gap-1 bg-white/10 backdrop-blur-sm rounded-xl p-1">
                        <button class="p-2 bg-white/20 text-white rounded-lg transition-all">
                            <i data-lucide="grid-3x3" class="w-4 h-4"></i>
                        </button>
                        <button class="p-2 text-white/60 hover:text-white rounded-lg transition-all">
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
                <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6 sticky top-24 space-y-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4 text-primary-600"></i>
                            Filters
                        </h3>
                        <button class="text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors">Reset All</button>
                    </div>

                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                        <input type="text" placeholder="Search products..."
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center justify-between">
                            <span>Category</span>
                            <span class="text-xs text-gray-400 font-normal">8</span>
                        </h4>
                        <div class="space-y-1.5">
                            <?php
                            $categories = [
                                ['name' => 'All Products', 'icon' => 'grid-3x3', 'count' => '2,847'],
                                ['name' => 'Electronics', 'icon' => 'laptop', 'count' => '2,341'],
                                ['name' => 'Fashion', 'icon' => 'shirt', 'count' => '1,892'],
                                ['name' => 'Home & Living', 'icon' => 'sofa', 'count' => '1,567'],
                                ['name' => 'Sports', 'icon' => 'trophy', 'count' => '984'],
                                ['name' => 'Beauty', 'icon' => 'sparkles', 'count' => '756'],
                                ['name' => 'Books', 'icon' => 'book-open', 'count' => '623'],
                                ['name' => 'Automotive', 'icon' => 'car', 'count' => '412'],
                            ];
                            foreach ($categories as $cat):
                            ?>
                            <label class="flex items-center gap-3 cursor-pointer group px-2 py-1.5 rounded-lg hover:bg-gray-50 transition-colors">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-primary-50 transition-colors">
                                    <i data-lucide="<?= $cat['icon'] ?>" class="w-3.5 h-3.5 text-gray-500 group-hover:text-primary-600 transition-colors"></i>
                                </div>
                                <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors flex-1"><?= $cat['name'] ?></span>
                                <span class="text-xs text-gray-400"><?= $cat['count'] ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Price Range</h4>
                        <div class="space-y-2">
                            <?php
                            $ranges = [
                                ['label' => 'Under $25', 'min' => 0, 'max' => 25],
                                ['label' => '$25 - $50', 'min' => 25, 'max' => 50],
                                ['label' => '$50 - $100', 'min' => 50, 'max' => 100],
                                ['label' => '$100 - $250', 'min' => 100, 'max' => 250],
                                ['label' => '$250 - $500', 'min' => 250, 'max' => 500],
                                ['label' => 'Over $500', 'min' => 500, 'max' => null],
                            ];
                            foreach ($ranges as $range):
                            ?>
                            <label class="flex items-center gap-3 cursor-pointer group px-2 py-1.5 rounded-lg hover:bg-gray-50 transition-colors">
                                <input type="radio" name="price" class="w-4 h-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors"><?= $range['label'] ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex items-center gap-3 mt-4">
                            <input type="number" placeholder="Min" value="0"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            <span class="text-gray-400 text-sm">-</span>
                            <input type="number" placeholder="Max"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Rating</h4>
                        <div class="space-y-2">
                            <?php for ($i = 4; $i >= 2; $i--): ?>
                            <label class="flex items-center gap-3 cursor-pointer group px-2 py-1.5 rounded-lg hover:bg-gray-50 transition-colors">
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

                    <button class="w-full py-3 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white text-sm font-medium rounded-xl transition-all shadow-sm hover:shadow-md">
                        <i data-lucide="check" class="w-4 h-4 inline mr-1.5"></i>
                        Apply Filters
                    </button>
                </div>
            </aside>

            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-6">
                    <p class="text-sm text-gray-500">
                        Showing <span class="font-medium text-gray-900">1-12</span> of <span class="font-medium text-gray-900">2,847</span> results
                    </p>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-400">Active filters:</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-primary-50 text-primary-700 text-xs font-medium rounded-full">
                            Electronics
                            <button class="hover:text-primary-900 transition-colors"><i data-lucide="x" class="w-3 h-3"></i></button>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-primary-50 text-primary-700 text-xs font-medium rounded-full">
                            $50 - $100
                            <button class="hover:text-primary-900 transition-colors"><i data-lucide="x" class="w-3 h-3"></i></button>
                        </span>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <?php
                    $shopProducts = [
                        ['name' => 'Wireless Headphones Pro', 'category' => 'Electronics', 'price' => 79.99, 'oldPrice' => 129.99, 'icon' => 'headphones', 'rating' => 5, 'badge' => 'sale', 'discount' => 38, 'desc' => 'Premium noise-canceling wireless headphones with 30h battery life.', 'ai' => true, 'reviews' => 342],
                        ['name' => 'Smart Watch Ultra', 'category' => 'Electronics', 'price' => 249.99, 'icon' => 'watch', 'rating' => 4, 'badge' => 'new', 'desc' => 'Advanced fitness tracking with GPS and heart rate monitor.', 'ai' => true, 'reviews' => 128],
                        ['name' => 'Minimalist Laptop Stand', 'category' => 'Electronics', 'price' => 39.99, 'icon' => 'monitor', 'rating' => 4, 'desc' => 'Ergonomic aluminum stand compatible with all laptops.', 'reviews' => 89],
                        ['name' => 'Bluetooth Speaker Boom', 'category' => 'Electronics', 'price' => 59.99, 'oldPrice' => 89.99, 'icon' => 'speaker', 'rating' => 4, 'badge' => 'sale', 'discount' => 33, 'desc' => 'Portable waterproof speaker with 360° surround sound.', 'reviews' => 215],
                        ['name' => 'Slim Fit Cotton Tee', 'category' => 'Fashion', 'price' => 24.99, 'oldPrice' => 39.99, 'icon' => 'shirt', 'rating' => 4, 'badge' => 'sale', 'discount' => 37, 'desc' => 'Premium cotton t-shirt with a modern slim fit design.', 'ai' => true, 'reviews' => 567],
                        ['name' => 'Denim Jacket Classic', 'category' => 'Fashion', 'price' => 89.99, 'icon' => 'jacket', 'rating' => 5, 'badge' => 'new', 'desc' => 'Timeless denim jacket crafted from premium materials.', 'reviews' => 43],
                        ['name' => 'USB-C Hub 7-in-1', 'category' => 'Electronics', 'price' => 34.99, 'icon' => 'usb', 'rating' => 4, 'desc' => 'Multi-port adapter with 4K HDMI, SD card reader and more.', 'reviews' => 156],
                        ['name' => 'Ergonomic Mouse Pad', 'category' => 'Electronics', 'price' => 24.99, 'icon' => 'mouse', 'rating' => 5, 'badge' => 'new', 'desc' => 'Memory foam wrist rest with smooth silk surface.', 'reviews' => 78],
                        ['name' => 'Running Shoes Pro', 'category' => 'Sports', 'price' => 129.99, 'oldPrice' => 179.99, 'icon' => 'footprints', 'rating' => 5, 'badge' => 'sale', 'discount' => 28, 'desc' => 'Lightweight running shoes with responsive cushioning.', 'ai' => true, 'reviews' => 423],
                        ['name' => 'Smart LED Desk Lamp', 'category' => 'Home & Living', 'price' => 89.99, 'oldPrice' => 119.99, 'icon' => 'lamp', 'rating' => 4, 'badge' => 'sale', 'discount' => 25, 'desc' => 'Adjustable brightness with wireless charging base.', 'reviews' => 91],
                        ['name' => 'Noise-Canceling Earbuds', 'category' => 'Electronics', 'price' => 149.99, 'icon' => 'ear', 'rating' => 5, 'desc' => 'True wireless earbuds with active noise cancellation.', 'ai' => true, 'reviews' => 234],
                        ['name' => 'Yoga Mat Premium', 'category' => 'Sports', 'price' => 44.99, 'icon' => 'circle-dot', 'rating' => 4, 'badge' => 'new', 'desc' => 'Extra thick non-slip yoga mat with carrying strap.', 'reviews' => 312],
                        ['name' => 'Premium Backpack', 'category' => 'Fashion', 'price' => 69.99, 'icon' => 'backpack', 'rating' => 4, 'desc' => 'Water-resistant laptop backpack with USB charging port.', 'reviews' => 167],
                        ['name' => 'Mechanical Keyboard', 'category' => 'Electronics', 'price' => 119.99, 'oldPrice' => 159.99, 'icon' => 'keyboard', 'rating' => 4, 'badge' => 'sale', 'discount' => 25, 'desc' => 'RGB mechanical keyboard with Cherry MX switches.', 'reviews' => 89],
                        ['name' => 'Smart Home Camera', 'category' => 'Home & Living', 'price' => 44.99, 'icon' => 'camera', 'rating' => 4, 'badge' => 'new', 'desc' => '1080p security camera with night vision and AI detection.', 'ai' => true, 'reviews' => 201],
                        ['name' => 'Wireless Charger Pad', 'category' => 'Electronics', 'price' => 29.99, 'icon' => 'smartphone', 'rating' => 5, 'desc' => 'Fast wireless charger compatible with all Qi devices.', 'reviews' => 445],
                    ];
                    foreach ($shopProducts as $product):
                        $id = 'prod_' . strtolower(str_replace([' ', "'", '-'], '_', $product['name']));
                    ?>
                    <div data-animate="animate-fade-in">
                        <?php
                        $icon = $product['icon'];
                        $name = $product['name'];
                        $category = $product['category'] ?? '';
                        $price = $product['price'];
                        $oldPrice = $product['oldPrice'] ?? null;
                        $rating = $product['rating'];
                        $badge = $product['badge'] ?? null;
                        $discount = $product['discount'] ?? null;
                        $description = $product['desc'] ?? '';
                        $aiRecommended = $product['ai'] ?? false;
                        $reviews = $product['reviews'] ?? rand(10, 500);
                        include 'components/product-card.php';
                        ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-500">Page <span class="font-medium text-gray-900">1</span> of <span class="font-medium text-gray-900">12</span></p>
                    <div class="flex items-center gap-2">
                        <button class="px-3.5 py-2 border border-gray-200 rounded-xl text-sm text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button class="px-4 py-2 bg-primary-600 text-white rounded-xl text-sm font-medium shadow-sm">1</button>
                        <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition-all">2</button>
                        <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition-all">3</button>
                        <span class="px-2 text-gray-400 text-sm">...</span>
                        <button class="px-4 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition-all">12</button>
                        <button class="px-3.5 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-700 transition-all">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>