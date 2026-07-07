document.addEventListener('DOMContentLoaded', () => {
    const cartContainer = document.getElementById('cart-items');
    const cartSummary = document.getElementById('cart-summary');
    const cartEmpty = document.getElementById('cart-empty');

    function renderCart() {
        const cart = Helpers.getCart();

        if (!cartContainer) return;

        if (cart.length === 0) {
            cartContainer.innerHTML = '';
            if (cartEmpty) cartEmpty.classList.remove('hidden');
            if (cartSummary) cartSummary.classList.add('hidden');
            return;
        }

        if (cartEmpty) cartEmpty.classList.add('hidden');
        if (cartSummary) cartSummary.classList.remove('hidden');

        cartContainer.innerHTML = cart
            .map(
                (item) => `
            <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-100 cart-item" data-id="${item.id}">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-50 to-secondary-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="${item.icon || 'package'}" class="w-8 h-8 text-primary-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-gray-900 truncate">${item.name}</h4>
                    <p class="text-sm text-gray-500">${Helpers.formatCurrency(item.price)} each</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="quantity-btn dec-qty" data-id="${item.id}">
                        <i data-lucide="minus" class="w-4 h-4"></i>
                    </button>
                    <span class="w-8 text-center font-semibold qty-display">${item.quantity}</span>
                    <button class="quantity-btn inc-qty" data-id="${item.id}">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="text-right min-w-[80px]">
                    <p class="font-bold text-gray-900">${Helpers.formatCurrency(item.price * item.quantity)}</p>
                    <button class="text-sm text-red-500 hover:text-red-700 mt-1 remove-item" data-id="${item.id}">
                        <i data-lucide="trash-2" class="w-4 h-4 inline"></i>
                    </button>
                </div>
            </div>
        `
            )
            .join('');

        lucide.createIcons();
        updateSummary();
        attachCartEvents();
    }

    function updateSummary() {
        const cart = Helpers.getCart();
        const subtotal = Helpers.getCartTotal();
        const shipping = subtotal > 100 ? 0 : 9.99;
        const tax = subtotal * 0.08;
        const total = subtotal + shipping + tax;

        const subtotalEl = document.getElementById('subtotal');
        const shippingEl = document.getElementById('shipping');
        const taxEl = document.getElementById('tax');
        const totalEl = document.getElementById('total');

        if (subtotalEl) subtotalEl.textContent = Helpers.formatCurrency(subtotal);
        if (shippingEl) shippingEl.textContent = shipping === 0 ? 'FREE' : Helpers.formatCurrency(shipping);
        if (taxEl) taxEl.textContent = Helpers.formatCurrency(tax);
        if (totalEl) totalEl.textContent = Helpers.formatCurrency(total);
    }

    function attachCartEvents() {
        document.querySelectorAll('.inc-qty').forEach((btn) => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const cart = Helpers.getCart();
                const item = cart.find((i) => i.id === id);
                if (item) {
                    Helpers.updateCartQuantity(id, item.quantity + 1);
                    renderCart();
                }
            });
        });

        document.querySelectorAll('.dec-qty').forEach((btn) => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const cart = Helpers.getCart();
                const item = cart.find((i) => i.id === id);
                if (item && item.quantity > 1) {
                    Helpers.updateCartQuantity(id, item.quantity - 1);
                    renderCart();
                }
            });
        });

        document.querySelectorAll('.remove-item').forEach((btn) => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                Helpers.removeFromCart(id);
                renderCart();
                Helpers.showToast('Item removed from cart');
            });
        });
    }

    renderCart();
});
