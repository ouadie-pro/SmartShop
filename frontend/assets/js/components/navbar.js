document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const searchToggle = document.getElementById('search-toggle');
    const searchBar = document.getElementById('search-bar');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileMenuBtn.innerHTML = isOpen
                ? '<i data-lucide="x" class="w-6 h-6"></i>'
                : '<i data-lucide="menu" class="w-6 h-6"></i>';
            lucide.createIcons();
        });
    }

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('hidden');
            if (!searchBar.classList.contains('hidden')) {
                searchInput?.focus();
            }
        });
    }

    if (searchInput && searchResults) {
        const performSearch = Helpers.debounce((query) => {
            if (query.length < 2) {
                searchResults.classList.add('hidden');
                return;
            }

            const sampleProducts = [
                { name: 'Wireless Headphones', price: 79.99, image: '' },
                { name: 'Smart Watch Pro', price: 249.99, image: '' },
                { name: 'Laptop Stand', price: 39.99, image: '' },
                { name: 'USB-C Hub', price: 29.99, image: '' },
                { name: 'Bluetooth Speaker', price: 59.99, image: '' },
            ];

            const results = sampleProducts.filter((p) =>
                p.name.toLowerCase().includes(query.toLowerCase())
            );

            if (results.length > 0) {
                searchResults.innerHTML = results
                    .map(
                        (p) => `
                        <a href="?page=product&id=${encodeURIComponent(p.name)}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-emerald-100 rounded-lg flex items-center justify-center">
                                <i data-lucide="package" class="w-5 h-5 text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">${p.name}</p>
                                <p class="text-sm text-emerald-600 font-semibold">${Helpers.formatCurrency(p.price)}</p>
                            </div>
                        </a>
                    `
                    )
                    .join('');
                lucide.createIcons();
                searchResults.classList.remove('hidden');
            } else {
                searchResults.innerHTML = `
                    <div class="px-4 py-6 text-center">
                        <i data-lucide="search-x" class="w-8 h-8 text-gray-300 mx-auto mb-2"></i>
                        <p class="text-sm text-gray-500">No products found</p>
                    </div>
                `;
                lucide.createIcons();
                searchResults.classList.remove('hidden');
            }
        }, 400);

        searchInput.addEventListener('input', (e) => performSearch(e.target.value));

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#search-bar') && !e.target.closest('#search-toggle')) {
                searchResults?.classList.add('hidden');
            }
        });
    }

    const userMenuBtn = document.getElementById('user-menu-btn');
    const userDropdown = document.getElementById('user-dropdown');

    if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#user-menu-btn') && !e.target.closest('#user-dropdown')) {
                userDropdown?.classList.add('hidden');
            }
        });
    }
});
