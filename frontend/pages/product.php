<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="?page=home" class="hover:text-primary-600">Home</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <a href="?page=shop" class="hover:text-primary-600">Shop</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <a href="?page=shop&category=electronics" class="hover:text-primary-600">Electronics</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-gray-900 font-medium">Wireless Headphones Pro</span>
        </div>

        <div class="grid lg:grid-cols-2 gap-12">
            <div class="space-y-4" data-animate="animate-fade-in">
                <div class="aspect-square bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl flex items-center justify-center relative">
                    <i data-lucide="headphones" class="w-32 h-32 text-gray-300"></i>
                    <span class="badge-sale top-5 right-5">-38%</span>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="aspect-square bg-gray-50 rounded-xl flex items-center justify-center border-2 <?= $i === 0 ? 'border-primary-500' : 'border-transparent hover:border-gray-200' ?> cursor-pointer transition-colors">
                        <i data-lucide="headphones" class="w-8 h-8 text-gray-300"></i>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div data-animate="animate-slide-in-right">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-primary-50 text-primary-700 text-xs font-medium px-3 py-1 rounded-full">Electronics</span>
                    <span class="bg-secondary-50 text-secondary-700 text-xs font-medium px-3 py-1 rounded-full">In Stock</span>
                </div>
                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-3">Wireless Headphones Pro</h1>
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center gap-1">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <i data-lucide="star" class="w-4 h-4 <?= $i < 5 ? 'text-amber-400 fill-current' : 'text-gray-200' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="text-sm text-gray-500">(2,341 reviews)</span>
                </div>
                <div class="flex items-baseline gap-3 mb-6">
                    <span class="text-4xl font-bold text-gray-900">$79.99</span>
                    <span class="text-xl text-gray-400 line-through">$129.99</span>
                    <span class="bg-red-50 text-red-600 text-sm font-semibold px-3 py-1 rounded-full">Save $50</span>
                </div>
                <p class="text-gray-500 leading-relaxed mb-8">
                    Experience premium sound quality with our flagship wireless headphones. 
                    Features active noise cancellation, 30-hour battery life, and ultra-comfortable 
                    memory foam ear cushions. Perfect for music lovers and professionals alike.
                </p>

                <div class="space-y-4 mb-8">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Color</h4>
                        <div class="flex gap-3">
                            <?php
                            $colors = [
                                ['name' => 'Matte Black', 'class' => 'bg-gray-900'],
                                ['name' => 'Pearl White', 'class' => 'bg-gray-100 border-2 border-gray-300'],
                                ['name' => 'Forest Green', 'class' => 'bg-emerald-700'],
                                ['name' => 'Midnight Blue', 'class' => 'bg-primary-800'],
                            ];
                            foreach ($colors as $color):
                            ?>
                            <button class="w-10 h-10 <?= $color['class'] ?> rounded-full <?= $color === $colors[0] ? 'ring-2 ring-offset-2 ring-primary-500' : '' ?> transition-all hover:scale-110" title="<?= $color['name'] ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Quantity</h4>
                        <div class="flex items-center gap-3">
                            <button class="quantity-btn rounded-lg"><i data-lucide="minus" class="w-4 h-4"></i></button>
                            <span class="w-10 text-center font-semibold text-lg">1</span>
                            <button class="quantity-btn rounded-lg"><i data-lucide="plus" class="w-4 h-4"></i></button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 mb-8">
                    <button class="btn-add-to-cart flex-1 py-4 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all text-base"
                            data-id="wireless_headphones_pro"
                            data-name="Wireless Headphones Pro"
                            data-price="79.99"
                            data-icon="headphones">
                        <i data-lucide="shopping-cart" class="w-5 h-5 inline mr-2"></i> Add to Cart
                    </button>
                    <button class="px-6 py-4 border border-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="border-t border-gray-100 pt-6 space-y-4">
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <i data-lucide="truck" class="w-5 h-5 text-secondary-600"></i>
                        Free shipping on orders over $100
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <i data-lucide="refresh-cw" class="w-5 h-5 text-primary-600"></i>
                        30-day easy returns
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <i data-lucide="shield-check" class="w-5 h-5 text-secondary-600"></i>
                        2-year warranty included
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="border-b border-gray-200 flex gap-6" data-tabs-container>
            <button class="px-1 py-4 text-sm font-medium border-b-2 text-primary-600 border-primary-600 transition-colors" data-tab="description">Description</button>
            <button class="px-1 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors" data-tab="specs">Specifications</button>
            <button class="px-1 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors" data-tab="reviews">Reviews (2,341)</button>
        </div>

        <div class="mt-8" data-tab-content="description">
            <div class="grid lg:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Product Description</h3>
                    <div class="text-gray-600 space-y-4 leading-relaxed">
                        <p>The Wireless Headphones Pro represent the pinnacle of audio engineering. Designed for audiophiles and professionals alike, these headphones deliver an immersive sound experience that transforms the way you listen to music, podcasts, and calls.</p>
                        <p>Featuring advanced active noise cancellation technology, you can block out distractions and focus on what matters most. The 30-hour battery life ensures all-day listening, while the quick-charge feature gives you 4 hours of playback from just 10 minutes of charging.</p>
                        <p>The memory foam ear cushions and adjustable headband provide exceptional comfort for extended listening sessions. The foldable design makes them perfect for travel, and the included carrying case keeps them protected on the go.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-8 border border-gray-100">
                    <h4 class="font-semibold text-gray-900 mb-4">Key Features</h4>
                    <ul class="space-y-4">
                        <?php
                        $features = [
                            'Active Noise Cancellation (ANC) with transparency mode',
                            '40mm custom drivers for rich, detailed sound',
                            '30-hour battery life with quick-charge support',
                            'Bluetooth 5.3 with multipoint connection',
                            'Built-in microphone with AI noise reduction',
                            'Memory foam ear cushions with premium leather',
                        ];
                        foreach ($features as $feature):
                        ?>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-secondary-500 flex-shrink-0 mt-0.5"></i>
                            <span class="text-sm text-gray-600"><?= $feature ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-8 hidden" data-tab-content="specs">
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <?php
                    $specs = [
                        ['Driver Size', '40mm'],
                        ['Frequency Response', '20Hz - 20kHz'],
                        ['Impedance', '32Ω'],
                        ['Battery Life', '30 hours'],
                        ['Charging Time', '2 hours (10 min for 4 hours)'],
                        ['Bluetooth', '5.3'],
                        ['Weight', '250g'],
                        ['Noise Cancellation', 'Active (up to 35dB)'],
                        ['Microphone', 'Dual beamforming'],
                        ['Warranty', '2 years'],
                    ];
                    foreach ($specs as $i => $spec):
                    ?>
                    <tr class="<?= $i % 2 === 0 ? 'bg-gray-50' : 'bg-white' ?>">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900 w-1/3"><?= $spec[0] ?></td>
                        <td class="px-6 py-3 text-sm text-gray-600"><?= $spec[1] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="mt-8 hidden" data-tab-content="reviews">
            <div class="space-y-6">
                <?php
                $reviews = [
                    ['name' => 'Alex M.', 'rating' => 5, 'date' => '2 weeks ago', 'text' => 'Absolutely incredible sound quality! The noise cancellation is a game-changer for my daily commute.', 'avatar' => 'AM', 'color' => 'from-primary-400 to-primary-600'],
                    ['name' => 'Jessica K.', 'rating' => 5, 'date' => '1 month ago', 'text' => 'Best headphones I\'ve ever owned. The battery life is amazing and they\'re so comfortable to wear all day.', 'avatar' => 'JK', 'color' => 'from-secondary-400 to-secondary-600'],
                    ['name' => 'David R.', 'rating' => 4, 'date' => '1 month ago', 'text' => 'Great sound and build quality. The app could use some improvements but overall a fantastic product.', 'avatar' => 'DR', 'color' => 'from-amber-400 to-amber-600'],
                ];
                foreach ($reviews as $review):
                ?>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br <?= $review['color'] ?> rounded-full flex items-center justify-center text-xs font-bold text-white"><?= $review['avatar'] ?></div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900"><?= $review['name'] ?></p>
                                <p class="text-xs text-gray-500"><?= $review['date'] ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <i data-lucide="star" class="w-3.5 h-3.5 <?= $i < $review['rating'] ? 'text-amber-400 fill-current' : 'text-gray-200' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm"><?= $review['text'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Related Products</h2>
                <p class="text-gray-500 text-sm mt-1">Customers who bought this also bought</p>
            </div>
            <a href="?page=shop" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php
            $related = [
                ['name' => 'Bluetooth Speaker Boom', 'price' => 59.99, 'icon' => 'speaker', 'rating' => 4],
                ['name' => 'Noise-Canceling Earbuds', 'price' => 149.99, 'icon' => 'ear', 'rating' => 5],
                ['name' => 'Wireless Charger Pad', 'price' => 29.99, 'icon' => 'smartphone', 'rating' => 5, 'badge' => 'new'],
                ['name' => 'USB-C Hub 7-in-1', 'price' => 34.99, 'icon' => 'usb', 'rating' => 4],
            ];
            foreach ($related as $product):
                $id = 'prod_rel_' . strtolower(str_replace([' ', "'", '-'], '_', $product['name']));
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
    </div>
</section>
