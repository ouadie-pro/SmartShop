document.addEventListener('DOMContentLoaded', () => {
    const nav = document.getElementById('main-nav');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const searchToggle = document.getElementById('search-toggle');
    const searchBar = document.getElementById('search-bar');
    const searchInput = document.getElementById('search-input');
    const searchInputMobile = document.getElementById('search-input-mobile');
    const searchResults = document.getElementById('search-results');
    const categoriesBtn = document.getElementById('categories-btn');
    const categoriesMenu = document.getElementById('categories-menu');
    const categoriesChevron = document.getElementById('categories-chevron');

    let lastScroll = 0;

    if (nav) {
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > 20) {
                nav.classList.add('shadow-soft');
            } else {
                nav.classList.remove('shadow-soft');
            }
            lastScroll = currentScroll;
        }, { passive: true });
    }

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', isOpen);
            document.body.classList.toggle('overflow-hidden', !isOpen);
            mobileMenuBtn.innerHTML = isOpen
                ? '<i data-lucide="menu" class="w-6 h-6"></i>'
                : '<i data-lucide="x" class="w-6 h-6"></i>';
            lucide.createIcons();
        });

        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                mobileMenuBtn.innerHTML = '<i data-lucide="menu" class="w-6 h-6"></i>';
                lucide.createIcons();
            });
        });
    }

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('hidden');
            if (!searchBar.classList.contains('hidden')) {
                setTimeout(() => searchInputMobile?.focus(), 100);
            }
        });
    }

    if (categoriesBtn && categoriesMenu) {
        let isCategoriesOpen = false;

        function toggleCategories(open) {
            isCategoriesOpen = open !== undefined ? open : !isCategoriesOpen;
            categoriesMenu.classList.toggle('hidden', !isCategoriesOpen);
            if (categoriesChevron) {
                categoriesChevron.style.transform = isCategoriesOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            }
            categoriesBtn.classList.toggle('bg-gray-50', isCategoriesOpen);
        }

        categoriesBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleCategories();
        });

        categoriesBtn.addEventListener('mouseenter', () => {
            toggleCategories(true);
        });

        categoriesMenu.addEventListener('mouseleave', () => {
            toggleCategories(false);
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#categories-dropdown')) {
                toggleCategories(false);
            }
        });
    }

    function performSearch(input) {
        if (!input || !searchResults) return;

        const handler = Helpers.debounce((query) => {
            if (query.length < 2) {
                searchResults.classList.add('hidden');
                return;
            }

            const sampleProducts = [
                { name: 'Wireless Headphones Pro', price: 79.99, icon: 'headphones' },
                { name: 'Smart Watch Ultra', price: 249.99, icon: 'watch' },
                { name: 'Minimalist Laptop Stand', price: 39.99, icon: 'monitor' },
                { name: 'USB-C Hub 7-in-1', price: 29.99, icon: 'usb' },
                { name: 'Bluetooth Speaker Boom', price: 59.99, icon: 'speaker' },
                { name: 'Ergonomic Mouse Pad', price: 24.99, icon: 'mouse' },
                { name: 'Smart LED Desk Lamp', price: 89.99, icon: 'lamp' },
                { name: 'Noise-Canceling Earbuds', price: 149.99, icon: 'ear' },
                { name: 'Premium Backpack', price: 69.99, icon: 'backpack' },
                { name: 'Mechanical Keyboard', price: 119.99, icon: 'keyboard' },
            ];

            const results = sampleProducts.filter((p) =>
                p.name.toLowerCase().includes(query.toLowerCase())
            );

            if (results.length > 0) {
                searchResults.innerHTML = `
                    <div class="px-4 py-2.5 border-b border-gray-100">
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Products (${results.length})</p>
                    </div>
                    ${results.map(
                        (p) => `
                        <a href="?page=product&name=${encodeURIComponent(p.name)}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors group">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary-50 to-secondary-50 rounded-xl flex items-center justify-center group-hover:from-primary-100 group-hover:to-secondary-100 transition-colors">
                                <i data-lucide="${p.icon}" class="w-5 h-5 text-primary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">${p.name}</p>
                                <p class="text-xs text-emerald-600 font-semibold">${Helpers.formatCurrency(p.price)}</p>
                            </div>
                            <i data-lucide="arrow-right" class="w-4 h-4 text-gray-300 group-hover:text-primary-500 transition-colors"></i>
                        </a>
                    `
                    ).join('')}
                `;
                lucide.createIcons();
                searchResults.classList.remove('hidden');
            } else {
                searchResults.innerHTML = `
                    <div class="px-4 py-8 text-center">
                        <div class="w-12 h-12 mx-auto bg-gray-50 rounded-xl flex items-center justify-center mb-3">
                            <i data-lucide="search-x" class="w-6 h-6 text-gray-300"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900 mb-1">No results found</p>
                        <p class="text-xs text-gray-500">Try adjusting your search terms</p>
                    </div>
                `;
                lucide.createIcons();
                searchResults.classList.remove('hidden');
            }
        }, 350);

        input.addEventListener('input', (e) => handler(e.target.value));

        input.addEventListener('focus', () => {
            if (input.value.length >= 2) {
                handler(input.value);
            }
        });
    }

    if (searchInput) performSearch(searchInput);
    if (searchInputMobile) performSearch(searchInputMobile);

    if (searchResults) {
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#search-results') &&
                !e.target.closest('#search-input') &&
                !e.target.closest('#search-input-mobile') &&
                !e.target.closest('#search-bar') &&
                !e.target.closest('#search-toggle')) {
                searchResults.classList.add('hidden');
            }
        });
    }

    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            const input = searchInput || searchInputMobile;
            if (input) {
                input.focus();
                if (window.innerWidth < 768 && searchBar) {
                    searchBar.classList.remove('hidden');
                    setTimeout(() => input.focus(), 100);
                }
            }
        }

        if (e.key === 'Escape') {
            if (searchResults) searchResults.classList.add('hidden');
            if (categoriesMenu) categoriesMenu.classList.add('hidden');
            if (categoriesChevron) categoriesChevron.style.transform = 'rotate(0deg)';
            if (searchBar && !searchBar.classList.contains('hidden') && window.innerWidth < 768) {
                searchBar.classList.add('hidden');
            }
        }
    });

    const cartBadges = document.querySelectorAll('.cart-badge');
    const cartItemCounts = document.querySelectorAll('.cart-item-count-mobile');

    function updateMobileCartCount() {
        const count = Helpers.getCartCount();
        cartItemCounts.forEach((el) => {
            el.textContent = count === 0 ? '0 items' : count + ' ' + (count === 1 ? 'item' : 'items');
        });
    }

    const origUpdate = Helpers.updateCartBadge;
    if (origUpdate) {
        Helpers.updateCartBadge = function () {
            origUpdate.call(Helpers);
            updateMobileCartCount();
        };
    }

    updateMobileCartCount();
});
