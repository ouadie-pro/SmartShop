document.addEventListener('DOMContentLoaded', () => {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotPanel = document.getElementById('chatbot-panel');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');
    const typingIndicator = document.getElementById('typing-indicator');

    if (!chatbotToggle || !chatbotPanel) return;

    const botResponses = [
        { keywords: ['hello', 'hi', 'hey'], response: 'Hello! Welcome to SmartShop. How can I help you today?' },
        { keywords: ['price', 'cost', 'how much'], response: 'Our products range from $9.99 to $499.99. You can browse our shop page for detailed pricing!' },
        { keywords: ['shipping', 'delivery', 'deliver'], response: 'We offer free shipping on orders over $100! Standard delivery takes 3-5 business days.' },
        { keywords: ['return', 'refund', 'exchange'], response: 'We have a 30-day return policy for all unused items. Refunds are processed within 5-7 business days.' },
        { keywords: ['track', 'order', 'where'], response: 'You can track your order from your profile page under "Order History".' },
        { keywords: ['discount', 'coupon', 'promo', 'code'], response: 'Sign up for our newsletter to get 10% off your first order! We also have seasonal sales.' },
        { keywords: ['help', 'support', 'contact'], response: 'You can reach our support team at support@smartshop.com or use the live chat during business hours.' },
        { keywords: ['recommend', 'suggestion', 'best'], response: 'I\'d love to help! Based on trending items, our customers love the Wireless Headphones Pro ($79.99) and the Smart Watch Ultra ($249.99). Would you like more details on either?' },
    ];

    function getBotResponse(message) {
        const lower = message.toLowerCase();
        for (const item of botResponses) {
            if (item.keywords.some((kw) => lower.includes(kw))) {
                return item.response;
            }
        }
        return 'Thank you for your message! For immediate help, you can check our FAQ or browse the shop page. Is there anything specific I can help you with?';
    }

    function addMessage(text, isUser = false) {
        if (!chatbotMessages) return;

        const div = document.createElement('div');
        div.className = `flex items-start gap-3 chatbot-message ${isUser ? 'justify-end' : ''}`;

        if (isUser) {
            div.innerHTML = `
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-2xl rounded-tr-sm px-4 py-3 max-w-[85%] shadow-sm">
                    <p class="text-sm leading-relaxed">${escapeHtml(text)}</p>
                </div>
                <div class="w-8 h-8 bg-gray-200 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i data-lucide="user" class="w-4 h-4 text-gray-500"></i>
                </div>
            `;
        } else {
            div.innerHTML = `
                <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                    <i data-lucide="bot" class="w-4 h-4 text-white"></i>
                </div>
                <div class="bg-white border border-gray-100 shadow-soft rounded-2xl rounded-tl-sm px-4 py-3 max-w-[85%]">
                    <p class="text-gray-700 text-sm leading-relaxed">${escapeHtml(text)}</p>
                </div>
            `;
        }

        if (typingIndicator) typingIndicator.classList.add('hidden');
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    async function handleSend() {
        const message = chatbotInput?.value.trim();
        if (!message) return;
        if (chatbotInput) chatbotInput.value = '';

        addMessage(message, true);

        if (typingIndicator) {
            typingIndicator.classList.remove('hidden');
            chatbotMessages?.scrollTo(0, chatbotMessages.scrollHeight);
        }

        await new Promise((r) => setTimeout(r, 800 + Math.random() * 1200));

        const response = getBotResponse(message);
        addMessage(response);
    }

    chatbotToggle.addEventListener('click', () => {
        const isHidden = chatbotPanel.classList.contains('hidden');
        chatbotPanel.classList.toggle('hidden');
        chatbotToggle.setAttribute('aria-expanded', isHidden);
    });

    if (chatbotClose) {
        chatbotClose.addEventListener('click', () => {
            chatbotPanel.classList.add('hidden');
            chatbotToggle.setAttribute('aria-expanded', 'false');
        });
    }

    if (chatbotSend) {
        chatbotSend.addEventListener('click', handleSend);
    }

    if (chatbotInput) {
        chatbotInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                handleSend();
            }
        });
    }

    chatbotToggle.setAttribute('aria-expanded', 'false');
    chatbotToggle.setAttribute('aria-label', 'Open AI assistant');
});
