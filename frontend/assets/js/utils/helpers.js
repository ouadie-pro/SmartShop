const Helpers = {
    formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        }).format(amount);
    },

    truncateText(text, maxLength = 100) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength).trim() + '...';
    },

    debounce(func, delay = 300) {
        let timeoutId;
        return function (...args) {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, args), delay);
        };
    },

    throttle(func, limit = 200) {
        let inThrottle;
        return function (...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => (inThrottle = false), limit);
            }
        };
    },

    generateId() {
        return Date.now().toString(36) + Math.random().toString(36).substr(2);
    },

    getQueryParam(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    },

    setQueryParam(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set(key, value);
        window.history.replaceState({}, '', url);
    },

    getCart() {
        try {
            return JSON.parse(localStorage.getItem('smartshop_cart')) || [];
        } catch {
            return [];
        }
    },

    setCart(cart) {
        localStorage.setItem('smartshop_cart', JSON.stringify(cart));
    },

    getCartCount() {
        const cart = this.getCart();
        return cart.reduce((sum, item) => sum + item.quantity, 0);
    },

    addToCart(product) {
        const cart = this.getCart();
        const existing = cart.find((item) => item.id === product.id);
        if (existing) {
            existing.quantity += product.quantity || 1;
        } else {
            cart.push({ ...product, quantity: product.quantity || 1 });
        }
        this.setCart(cart);
        this.updateCartBadge();
        return cart;
    },

    removeFromCart(productId) {
        let cart = this.getCart();
        cart = cart.filter((item) => item.id !== productId);
        this.setCart(cart);
        this.updateCartBadge();
        return cart;
    },

    updateCartQuantity(productId, quantity) {
        const cart = this.getCart();
        const item = cart.find((item) => item.id === productId);
        if (item) {
            item.quantity = Math.max(1, quantity);
        }
        this.setCart(cart);
        this.updateCartBadge();
        return cart;
    },

    getCartTotal() {
        const cart = this.getCart();
        return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    },

    clearCart() {
        localStorage.removeItem('smartshop_cart');
        this.updateCartBadge();
    },

    updateCartBadge() {
        const count = this.getCartCount();
        const badges = document.querySelectorAll('.cart-badge');
        badges.forEach((badge) => {
            badge.textContent = count;
            badge.classList.toggle('hidden', count === 0);
        });
    },

    showToast(message, type = 'success') {
        const container =
            document.querySelector('.toast-container') ||
            (() => {
                const el = document.createElement('div');
                el.className = 'toast-container';
                document.body.appendChild(el);
                return el;
            })();

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <span>${message}</span>
        `;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'all 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.bottom >= 0
        );
    },

    onScrollAnimation() {
        const elements = document.querySelectorAll('[data-animate]');
        elements.forEach((el) => {
            if (this.isInViewport(el)) {
                el.classList.add(el.dataset.animate || 'animate-fade-in');
            }
        });
    },
};

document.addEventListener('DOMContentLoaded', () => {
    Helpers.updateCartBadge();
    Helpers.onScrollAnimation();
    window.addEventListener('scroll', () => Helpers.onScrollAnimation());
});
