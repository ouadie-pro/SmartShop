<button id="chatbot-toggle" class="fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white rounded-2xl shadow-elevated hover:shadow-glow flex items-center justify-center transition-all pulse-ring">
    <i data-lucide="message-circle" class="w-7 h-7"></i>
</button>

<div id="chatbot-panel" class="hidden fixed bottom-6 right-6 z-50 w-[360px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-elevated border border-gray-100 flex flex-col overflow-hidden">
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i data-lucide="bot" class="w-5 h-5 text-white"></i>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm">Smart Assistant</h3>
                <p class="text-white/70 text-xs">AI-Powered</p>
            </div>
        </div>
        <div class="flex items-center gap-1">
            <button class="p-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors" title="Minimize">
                <i data-lucide="minus" class="w-4 h-4"></i>
            </button>
            <button id="chatbot-close" class="p-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors" title="Close">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <div id="chatbot-messages" class="flex-1 p-4 space-y-3 overflow-y-auto max-h-[400px] custom-scrollbar bg-gray-50/50">
        <div class="chatbot-message bot self-start max-w-[85%] p-3 rounded-xl text-sm bg-white border border-gray-100 shadow-soft">
            <p class="text-gray-700">Hi there! 👋 I'm your SmartShop assistant. How can I help you today?</p>
        </div>
        <div class="chatbot-message bot self-start max-w-[85%] p-3 rounded-xl text-sm bg-white border border-gray-100 shadow-soft">
            <p class="text-gray-700 text-xs">Try asking me about <span class="text-primary-600 font-medium">pricing</span>, <span class="text-primary-600 font-medium">shipping</span>, or <span class="text-primary-600 font-medium">returns</span>!</p>
        </div>
    </div>

    <div class="p-4 border-t border-gray-100 bg-white">
        <div class="flex items-center gap-2">
            <input type="text" id="chatbot-input" placeholder="Type your message..." class="flex-1 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all">
            <button id="chatbot-send" class="p-2.5 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-xl hover:shadow-md transition-all">
                <i data-lucide="send" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-[10px] text-gray-400 text-center mt-2">AI assistant may generate inaccurate responses</p>
    </div>
</div>
