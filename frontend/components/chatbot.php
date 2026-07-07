<button id="chatbot-toggle" class="fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white rounded-2xl shadow-elevated hover:shadow-glow flex items-center justify-center transition-all duration-300 hover:scale-105 active:scale-95 pulse-ring">
    <span class="absolute -top-1 -right-1 w-4 h-4 bg-secondary-500 border-2 border-white rounded-full"></span>
    <i data-lucide="bot" class="w-7 h-7"></i>
</button>

<div id="chatbot-panel" class="hidden fixed bottom-6 right-6 z-50 w-[380px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-elevated border border-gray-100 flex flex-col overflow-hidden origin-bottom-right transition-all duration-300" role="dialog" aria-modal="false" aria-label="AI Shopping Assistant">
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-4 flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center ring-2 ring-white/20">
                <i data-lucide="bot" class="w-5 h-5 text-white"></i>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm">Smart Assistant</h3>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-1.5 h-1.5 bg-secondary-400 rounded-full"></span>
                    <p class="text-white/70 text-xs">Online</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-1">
            <button id="chatbot-close" type="button" class="p-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all" aria-label="Close chatbot">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <div id="chatbot-messages" class="flex-1 p-4 space-y-4 overflow-y-auto max-h-[420px] min-h-[300px] custom-scrollbar bg-gray-50/50">
        <div class="flex items-start gap-3 chatbot-message bot">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                <i data-lucide="bot" class="w-4 h-4 text-white"></i>
            </div>
            <div class="bg-white border border-gray-100 shadow-soft rounded-2xl rounded-tl-sm px-4 py-3 max-w-[85%]">
                <p class="text-gray-700 text-sm leading-relaxed">Hi there! 👋 I'm your AI shopping assistant. I can help you find products, compare prices, check orders, and more!</p>
            </div>
        </div>

        <div class="flex items-start gap-3 chatbot-message bot">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                <i data-lucide="bot" class="w-4 h-4 text-white"></i>
            </div>
            <div class="bg-white border border-gray-100 shadow-soft rounded-2xl rounded-tl-sm px-4 py-3 max-w-[85%]">
                <p class="text-gray-700 text-sm leading-relaxed">Here's what I can do for you:</p>
                <div class="mt-2 space-y-1.5">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-primary-500"></i>
                        <span>Personalized product recommendations</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-primary-500"></i>
                        <span>Smart product search & filtering</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i data-lucide="truck" class="w-3.5 h-3.5 text-primary-500"></i>
                        <span>Order tracking & shipping updates</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-primary-500"></i>
                        <span>Returns & exchange assistance</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-start gap-3 justify-end chatbot-message user">
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-2xl rounded-tr-sm px-4 py-3 max-w-[85%] shadow-sm">
                <p class="text-sm leading-relaxed">What wireless headphones do you recommend under $100?</p>
            </div>
            <div class="w-8 h-8 bg-gray-200 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                <i data-lucide="user" class="w-4 h-4 text-gray-500"></i>
            </div>
        </div>

        <div class="flex items-start gap-3 chatbot-message bot">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                <i data-lucide="bot" class="w-4 h-4 text-white"></i>
            </div>
            <div class="bg-white border border-gray-100 shadow-soft rounded-2xl rounded-tl-sm px-4 py-3 max-w-[85%]">
                <p class="text-gray-700 text-sm leading-relaxed">Great choice! Here are my top picks under $100:</p>
                <div class="mt-3 space-y-2">
                    <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-2.5 hover:bg-primary-50/50 transition-colors cursor-pointer border border-transparent hover:border-primary-100">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                            <i data-lucide="headphones" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900">Wireless Headphones Pro</p>
                            <p class="text-xs text-gray-500">Noise-canceling · 30h battery</p>
                        </div>
                        <span class="text-sm font-bold text-gray-900">$79.99</span>
                    </div>
                    <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-2.5 hover:bg-primary-50/50 transition-colors cursor-pointer border border-transparent hover:border-primary-100">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                            <i data-lucide="ear" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900">Noise-Canceling Earbuds</p>
                            <p class="text-xs text-gray-500">True wireless · IPX5 waterproof</p>
                        </div>
                        <span class="text-sm font-bold text-gray-900">$149.99</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Would you like me to compare these for you? 😊</p>
            </div>
        </div>

        <div id="typing-indicator" class="hidden items-start gap-3 chatbot-message bot" role="status" aria-label="AI is typing">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                <i data-lucide="bot" class="w-4 h-4 text-white"></i>
            </div>
            <div class="bg-white border border-gray-100 shadow-soft rounded-2xl rounded-tl-sm px-4 py-3.5">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-primary-400 rounded-full animate-bounce" style="animation-delay: 0s"></span>
                    <span class="w-2 h-2 bg-primary-500 rounded-full animate-bounce" style="animation-delay: 0.15s"></span>
                    <span class="w-2 h-2 bg-primary-600 rounded-full animate-bounce" style="animation-delay: 0.3s"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 border-t border-gray-100 bg-white flex-shrink-0">
        <div class="flex items-center gap-2">
            <div class="flex-1 relative">
                <input type="text" id="chatbot-input" placeholder="Ask me anything..."
                       class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-gray-600 transition-colors" aria-label="Attach file">
                    <i data-lucide="paperclip" class="w-4 h-4"></i>
                </button>
            </div>
            <button id="chatbot-send" type="button" class="p-2.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white rounded-xl transition-all shadow-sm hover:shadow-md active:scale-95" aria-label="Send message">
                <i data-lucide="send" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="flex items-center justify-between mt-2.5">
            <div class="flex items-center gap-2 overflow-x-auto">
                <button type="button" class="chatbot-suggestion px-2.5 py-1 bg-gray-100 hover:bg-primary-50 hover:text-primary-700 text-gray-600 text-[11px] font-medium rounded-full transition-all whitespace-nowrap border border-transparent hover:border-primary-200" onclick="document.getElementById('chatbot-input').value = 'Recommend me some products'; document.getElementById('chatbot-input').focus();">
                    <i data-lucide="sparkles" class="w-3 h-3 inline mr-1"></i>Recommend
                </button>
                <button type="button" class="chatbot-suggestion px-2.5 py-1 bg-gray-100 hover:bg-primary-50 hover:text-primary-700 text-gray-600 text-[11px] font-medium rounded-full transition-all whitespace-nowrap border border-transparent hover:border-primary-200" onclick="document.getElementById('chatbot-input').value = 'Track my order'; document.getElementById('chatbot-input').focus();">
                    <i data-lucide="truck" class="w-3 h-3 inline mr-1"></i>Track Order
                </button>
                <button type="button" class="chatbot-suggestion px-2.5 py-1 bg-gray-100 hover:bg-primary-50 hover:text-primary-700 text-gray-600 text-[11px] font-medium rounded-full transition-all whitespace-nowrap border border-transparent hover:border-primary-200" onclick="document.getElementById('chatbot-input').value = 'How do returns work?'; document.getElementById('chatbot-input').focus();">
                    <i data-lucide="refresh-cw" class="w-3 h-3 inline mr-1"></i>Returns
                </button>
            </div>
            <p class="text-[10px] text-gray-400 flex-shrink-0 ml-2">Powered by AI</p>
        </div>
    </div>
</div>