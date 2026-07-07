<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <div class="flex items-center gap-8">
                <a href="?page=home" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-600 to-secondary-500 rounded-lg flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-primary-800 to-primary-600 bg-clip-text text-transparent">Smart<span class="text-secondary-600">Shop</span></span>
                </a>

                <div class="hidden lg:flex items-center gap-1">
                    <a href="?page=home"
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-colors <?= ($_GET['page'] ?? 'home') === 'home' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                        Home
                    </a>
                    <a href="?page=shop"
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-colors <?= ($_GET['page'] ?? '') === 'shop' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                        Shop
                    </a>
                    <a href="?page=shop&category=deals"
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-colors text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                        <span class="flex items-center gap-1.5">
                            Deals
                            <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">SALE</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="hidden md:flex items-center flex-1 max-w-md mx-6">
                <div class="relative w-full" id="search-bar-container">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="text"
                               id="search-input"
                               placeholder="Search products..."
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all"
                               autocomplete="off">
                    </div>
                    <div id="search-results" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-elevated border border-gray-100 max-h-80 overflow-y-auto z-50"></div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button id="search-toggle" class="md:hidden p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-colors">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                <a href="?page=cart" class="relative p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-colors">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    <span class="cart-badge hidden absolute -top-1 -right-1 bg-primary-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] flex items-center justify-center rounded-full shadow-sm">0</span>
                </a>

                <div class="hidden lg:flex items-center gap-2 ml-2">
                    <a href="?page=login" class="px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-colors">
                        Sign In
                    </a>
                    <a href="?page=register" class="px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 rounded-xl transition-all shadow-sm hover:shadow-md">
                        Get Started
                    </a>
                </div>

                <button id="mobile-menu-btn" class="lg:hidden p-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-colors">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="search-bar" class="hidden md:hidden px-4 pb-4">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input type="text" placeholder="Search products..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100 bg-white">
        <div class="px-4 py-3 space-y-1">
            <a href="?page=home" class="block px-4 py-2.5 text-sm font-medium rounded-xl <?= ($_GET['page'] ?? 'home') === 'home' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                <i data-lucide="home" class="w-4 h-4 inline mr-2"></i>Home
            </a>
            <a href="?page=shop" class="block px-4 py-2.5 text-sm font-medium rounded-xl <?= ($_GET['page'] ?? '') === 'shop' ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' ?>">
                <i data-lucide="shopping-bag" class="w-4 h-4 inline mr-2"></i>Shop
            </a>
            <a href="?page=shop&category=deals" class="block px-4 py-2.5 text-sm font-medium rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                <i data-lucide="percent" class="w-4 h-4 inline mr-2"></i>Deals
                <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full ml-2">SALE</span>
            </a>
        </div>
        <div class="border-t border-gray-100 px-4 py-3 flex gap-2">
            <a href="?page=login" class="flex-1 px-4 py-2.5 text-sm font-medium text-center text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                Sign In
            </a>
            <a href="?page=register" class="flex-1 px-4 py-2.5 text-sm font-medium text-center text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:shadow-md transition-all">
                Get Started
            </a>
        </div>
    </div>
</nav>
