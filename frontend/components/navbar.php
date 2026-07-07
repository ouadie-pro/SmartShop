<nav class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 transition-shadow duration-300" id="main-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <div class="flex items-center gap-6 lg:gap-10">
                <a href="?page=home" class="flex items-center gap-2.5 group flex-shrink-0">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-600 to-secondary-500 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-primary-800 via-primary-600 to-primary-700 bg-clip-text text-transparent">Smart<span class="text-secondary-600">Shop</span></span>
                </a>

                <div class="hidden lg:flex items-center gap-0.5">
                    <a href="?page=home"
                       class="relative px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 group <?= ($_GET['page'] ?? 'home') === 'home' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                        <span class="relative z-10">Home</span>
                        <?php if (($_GET['page'] ?? 'home') === 'home'): ?>
                        <span class="absolute bottom-1 left-4 right-4 h-0.5 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="?page=shop"
                       class="relative px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 <?= ($_GET['page'] ?? '') === 'shop' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                        <span class="relative z-10">Shop</span>
                        <?php if (($_GET['page'] ?? '') === 'shop'): ?>
                        <span class="absolute bottom-1 left-4 right-4 h-0.5 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>

                    <div class="relative" id="categories-dropdown">
                        <button id="categories-btn"
                                class="flex items-center gap-1.5 px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 text-gray-600 hover:text-gray-900 hover:bg-gray-50 group">
                            <span>Categories</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-transform duration-200" id="categories-chevron"></i>
                        </button>
                        <div id="categories-menu" class="hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-2xl shadow-elevated border border-gray-100 py-3 z-50">
                            <div class="px-3 pb-2 mb-2 border-b border-gray-100">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Categories</p>
                            </div>
                            <?php
                            $catLinks = [
                                ['name' => 'Electronics', 'icon' => 'laptop', 'count' => '2,341'],
                                ['name' => 'Fashion', 'icon' => 'shirt', 'count' => '1,892'],
                                ['name' => 'Home & Living', 'icon' => 'sofa', 'count' => '1,567'],
                                ['name' => 'Sports & Outdoors', 'icon' => 'trophy', 'count' => '984'],
                                ['name' => 'Beauty & Health', 'icon' => 'sparkles', 'count' => '756'],
                                ['name' => 'Books & Media', 'icon' => 'book-open', 'count' => '623'],
                            ];
                            foreach ($catLinks as $cat):
                            ?>
                            <a href="?page=shop&category=<?= urlencode(strtolower(str_replace([' & ', ' '], '-', $cat['name']))) ?>"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg flex items-center justify-center group-hover:from-primary-50 group-hover:to-primary-100 transition-colors">
                                    <i data-lucide="<?= $cat['icon'] ?>" class="w-4 h-4 text-gray-500 group-hover:text-primary-600 transition-colors"></i>
                                </div>
                                <span class="flex-1"><?= $cat['name'] ?></span>
                                <span class="text-xs text-gray-400"><?= $cat['count'] ?></span>
                            </a>
                            <?php endforeach; ?>
                            <div class="mt-2 pt-2 border-t border-gray-100 px-3">
                                <a href="?page=shop" class="flex items-center justify-center gap-1 py-2 text-xs font-medium text-primary-600 hover:text-primary-700 transition-colors">
                                    View All Categories <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="?page=ai-assistant"
                       class="relative px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 text-gray-600 hover:text-gray-900 hover:bg-gray-50 flex items-center gap-1.5">
                        <span>AI Assistant</span>
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-gradient-to-r from-secondary-500 to-secondary-600 text-white text-[9px] font-bold rounded-full">
                            <i data-lucide="zap" class="w-2.5 h-2.5"></i> NEW
                        </span>
                    </a>
                </div>
            </div>

            <div class="hidden md:flex items-center flex-1 max-w-md mx-6">
                <div class="relative w-full group">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                        <input type="text"
                               id="search-input"
                               placeholder="Search products..."
                               class="w-full pl-10 pr-12 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none"
                               autocomplete="off">
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                            <kbd class="hidden sm:inline-flex items-center px-1.5 py-0.5 bg-gray-100 border border-gray-200 rounded text-[10px] font-medium text-gray-400">⌘K</kbd>
                        </div>
                    </div>
                    <div id="search-results" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-elevated border border-gray-100 max-h-96 overflow-y-auto z-50"></div>
                </div>
            </div>

            <div class="flex items-center gap-1 sm:gap-2">
                <button id="search-toggle" class="md:hidden p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200" aria-label="Toggle search">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                <a href="?page=cart" class="relative p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200 group" aria-label="Shopping cart">
                    <i data-lucide="shopping-cart" class="w-5 h-5 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="cart-badge hidden absolute -top-1 -right-1 bg-gradient-to-r from-primary-600 to-primary-700 text-white text-[10px] font-bold min-w-[18px] h-[18px] flex items-center justify-center rounded-full shadow-sm ring-2 ring-white">0</span>
                </a>

                <a href="?page=profile" class="hidden sm:block relative p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200" aria-label="User profile">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </a>

                <div class="hidden lg:flex items-center gap-2 ml-2 border-l border-gray-200 pl-3">
                    <a href="?page=login"
                       class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all duration-200">
                        Sign In
                    </a>
                    <a href="?page=register"
                       class="relative px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md overflow-hidden group">
                        <span class="relative z-10">Get Started</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-primary-700 to-primary-800 opacity-0 group-hover:opacity-100 transition-opacity duration-200"></span>
                    </a>
                </div>

                <button id="mobile-menu-btn" class="lg:hidden p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200" aria-label="Toggle menu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="search-bar" class="hidden md:hidden border-t border-gray-100 bg-white px-4 pb-4 pt-3">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" id="search-input-mobile" placeholder="What are you looking for?" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100 bg-white max-h-[calc(100vh-4rem)] overflow-y-auto">
        <div class="px-4 py-3 space-y-0.5">
            <a href="?page=home"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 <?= ($_GET['page'] ?? 'home') === 'home' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                <div class="w-8 h-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg flex items-center justify-center <?= (($_GET['page'] ?? 'home') === 'home') ? 'from-primary-50 to-primary-100' : '' ?>">
                    <i data-lucide="home" class="w-4 h-4"></i>
                </div>
                <span class="flex-1">Home</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300"></i>
            </a>
            <a href="?page=shop"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 <?= ($_GET['page'] ?? '') === 'shop' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                <div class="w-8 h-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg flex items-center justify-center <?= (($_GET['page'] ?? '') === 'shop') ? 'from-primary-50 to-primary-100' : '' ?>">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                </div>
                <span class="flex-1">Shop</span>
                <span class="text-xs text-gray-400">All Products</span>
            </a>

            <div class="px-4 py-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Categories</p>
                <div class="grid grid-cols-2 gap-1">
                    <?php
                    $mobileCats = [
                        ['name' => 'Electronics', 'icon' => 'laptop'],
                        ['name' => 'Fashion', 'icon' => 'shirt'],
                        ['name' => 'Home & Living', 'icon' => 'sofa'],
                        ['name' => 'Sports', 'icon' => 'trophy'],
                        ['name' => 'Beauty', 'icon' => 'sparkles'],
                        ['name' => 'Books', 'icon' => 'book-open'],
                    ];
                    foreach ($mobileCats as $cat):
                    ?>
                    <a href="?page=shop&category=<?= urlencode(strtolower(str_replace([' & ', ' '], '-', $cat['name']))) ?>"
                       class="flex items-center gap-2 px-3 py-2 text-xs text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                        <i data-lucide="<?= $cat['icon'] ?>" class="w-3.5 h-3.5 text-gray-400"></i>
                        <?= $cat['name'] ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="?page=ai-assistant"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                <div class="w-8 h-8 bg-gradient-to-br from-secondary-50 to-secondary-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="bot" class="w-4 h-4 text-secondary-600"></i>
                </div>
                <span class="flex-1">AI Assistant</span>
                <span class="px-1.5 py-0.5 bg-gradient-to-r from-secondary-500 to-secondary-600 text-white text-[9px] font-bold rounded-full">NEW</span>
            </a>

            <div class="border-t border-gray-100 my-2"></div>

            <a href="?page=cart"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                <div class="w-8 h-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg flex items-center justify-center relative">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    <span class="cart-badge hidden absolute -top-1 -right-1 bg-gradient-to-r from-primary-600 to-primary-700 text-white text-[8px] font-bold min-w-[14px] h-[14px] flex items-center justify-center rounded-full ring-2 ring-white">0</span>
                </div>
                <span class="flex-1">Cart</span>
                <span class="text-xs text-gray-400 cart-item-count-mobile">0 items</span>
            </a>
            <a href="?page=profile"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                <div class="w-8 h-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </div>
                <span class="flex-1">Profile</span>
            </a>
        </div>

        <div class="border-t border-gray-100 px-4 py-4 space-y-3 bg-gray-50/50">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Account</p>
            <a href="?page=login" class="block w-full py-2.5 px-4 text-sm font-medium text-center text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                <i data-lucide="log-in" class="w-4 h-4 inline mr-2"></i> Sign In
            </a>
            <a href="?page=register" class="block w-full py-2.5 px-4 text-sm font-medium text-center text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:shadow-md transition-all duration-200">
                <i data-lucide="user-plus" class="w-4 h-4 inline mr-2"></i> Create Account
            </a>
        </div>
    </div>
</nav>
