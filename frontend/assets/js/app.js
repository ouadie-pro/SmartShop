document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const currentYearElements = document.querySelectorAll('[data-current-year]');
    currentYearElements.forEach((el) => {
        el.textContent = new Date().getFullYear();
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add(entry.target.dataset.animate || 'animate-fade-in');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1 }
    );

    document.querySelectorAll('[data-animate]').forEach((el) => {
        observer.observe(el);
    });

    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach((item) => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        if (question && answer) {
            question.addEventListener('click', () => {
                const isOpen = answer.classList.contains('open');
                faqItems.forEach((i) => {
                    i.querySelector('.faq-answer')?.classList.remove('open');
                    const icon = i.querySelector('.faq-icon');
                    if (icon) icon.style.transform = 'rotate(0deg)';
                });
                if (!isOpen) {
                    answer.classList.add('open');
                    const icon = item.querySelector('.faq-icon');
                    if (icon) icon.style.transform = 'rotate(180deg)';
                }
            });
        }
    });

    const tabs = document.querySelectorAll('[data-tab]');
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;
            const container = tab.closest('[data-tabs-container]');
            if (!container) return;

            container.querySelectorAll('[data-tab]').forEach((t) => {
                t.classList.remove('text-primary-600', 'border-primary-600');
                t.classList.add('text-gray-500', 'border-transparent');
            });
            tab.classList.remove('text-gray-500', 'border-transparent');
            tab.classList.add('text-primary-600', 'border-primary-600');

            container.querySelectorAll('[data-tab-content]').forEach((c) => {
                c.classList.add('hidden');
            });
            const content = container.querySelector(`[data-tab-content="${target}"]`);
            if (content) content.classList.remove('hidden');
        });
    });

    const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');
    addToCartButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            const product = {
                id: this.dataset.id || Helpers.generateId(),
                name: this.dataset.name || 'Product',
                price: parseFloat(this.dataset.price) || 0,
                icon: this.dataset.icon || 'package',
                quantity: 1,
            };
            Helpers.addToCart(product);
            Helpers.showToast(`${product.name} added to cart!`);

            const originalHtml = this.innerHTML;
            this.innerHTML = '<i data-lucide="check" class="w-5 h-5"></i> Added';
            this.disabled = true;
            this.classList.remove('hover:bg-primary-700');
            this.classList.add('bg-emerald-600', 'cursor-default');
            lucide.createIcons();

            setTimeout(() => {
                this.innerHTML = originalHtml;
                this.disabled = false;
                this.classList.add('hover:bg-primary-700');
                this.classList.remove('bg-emerald-600', 'cursor-default');
                lucide.createIcons();
            }, 2000);
        });
    });

    const rangeSliders = document.querySelectorAll('input[type="range"]');
    rangeSliders.forEach((slider) => {
        const output = document.getElementById(slider.dataset.output);
        if (output) {
            slider.addEventListener('input', () => {
                output.textContent = slider.value;
            });
        }
    });

    console.log('%c SmartShop ', 'background:#1e1b4b;color:#10b981;font-size:16px;font-weight:bold;padding:8px 12px;border-radius:4px;');
    console.log('%c Modern E-Commerce Platform', 'color:#6366f1;font-size:12px;');
});
