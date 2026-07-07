document.addEventListener('DOMContentLoaded', () => {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotPanel = document.getElementById('chatbot-panel');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');

    if (!chatbotToggle || !chatbotPanel) return;

    const botResponses = [
        { keywords: ['hello', 'hi', 'hey'], response: 'Hello! Welcome to SmartShop. How can I help you today?' },
        { keywords: ['price', 'cost', 'how much'], response: 'Our products range from $9.99 to $499.99. You can browse our shop page for detailed pricing!' },
        { keywords: ['shipping', 'delivery', 'deliver'], response: 'We offer free shipping on orders over $100! Standard delivery takes 3-5 business days.' },
        { keywords: ['return', 'refund'], response: 'We have a 30-day return policy for all unused items. Refunds are processed within 5-7 business days.' },
        { keywords: ['track', 'order'], response: 'You can track your order from your profile page under "Order History".' },
        { keywords: ['discount', 'coupon', 'promo'], response: 'Sign up for our newsletter to get 10% off your first order! We also have seasonal sales.' },
        { keywords: ['help', 'support', 'contact'], response: 'You can reach our support team at support@smartshop.com or use the live chat during business hours.' },
    ];

    function getBotResponse(message) {
        const lower = message.toLowerCase();
        for (const item of botResponses) {
            if (item.keywords.some((kw) => lower.includes(kw))) {
                return item.response;
            }
        }
        return 'Thank you for your message! Our team will get back to you shortly. For immediate help, check our FAQ section.';
    }

    function addMessage(text, isUser = false) {
        if (!chatbotMessages) return;
        const div = document.createElement('div');
        div.className = `chatbot-message ${isUser ? 'user' : 'bot'} max-w-[85%] p-3 rounded-xl text-sm`;
        div.textContent = text;
        chatbotMessages.appendChild(div);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    async function handleSend() {
        const message = chatbotInput?.value.trim();
        if (!message) return;

        addMessage(message, true);
        if (chatbotInput) chatbotInput.value = '';

        const typingIndicator = document.createElement('div');
        typingIndicator.className = 'chatbot-message bot self-start bg-gray-100 p-3 rounded-xl text-sm';
        typingIndicator.innerHTML = '<div class="loading-spinner w-5 h-5 border-2 border-t-indigo-600"></div>';
        chatbotMessages?.appendChild(typingIndicator);
        chatbotMessages?.scrollTo(0, chatbotMessages.scrollHeight);

        await new Promise((r) => setTimeout(r, 1000 + Math.random() * 1000));

        typingIndicator.remove();
        const response = getBotResponse(message);
        addMessage(response);
    }

    chatbotToggle.addEventListener('click', () => {
        chatbotPanel.classList.toggle('hidden');
        chatbotToggle.classList.toggle('hidden');
        if (!chatbotPanel.classList.contains('hidden') && chatbotMessages?.children.length === 0) {
            addMessage('Hi there! 👋 I\'m your SmartShop assistant. How can I help you today?');
        }
    });

    if (chatbotClose) {
        chatbotClose.addEventListener('click', () => {
            chatbotPanel.classList.add('hidden');
            chatbotToggle.classList.remove('hidden');
        });
    }

    if (chatbotSend) {
        chatbotSend.addEventListener('click', handleSend);
    }

    if (chatbotInput) {
        chatbotInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') handleSend();
        });
    }
});
