<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-12 lg:py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">
            <div class="sm:col-span-2 lg:col-span-2">
                <a href="?page=home" class="inline-flex items-center gap-2.5 mb-4 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-secondary-500 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Smart<span class="text-secondary-400">Shop</span></span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-sm">
                    Discover the future of shopping with AI-powered recommendations, 
                    smart product comparisons, and a seamless shopping experience 
                    tailored just for you.
                </p>

                <div class="mb-6">
                    <p class="text-sm font-semibold text-white mb-3">Stay in the loop</p>
                    <form class="flex gap-2" onsubmit="event.preventDefault(); alert('Thanks for subscribing!');">
                        <input type="email" placeholder="Enter your email"
                               class="flex-1 px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-sm text-white placeholder-gray-500 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all">
                        <button type="submit"
                                class="px-4 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex-shrink-0">
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </form>
                    <p class="text-xs text-gray-500 mt-2">Get 10% off your first order</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-primary-600 rounded-xl flex items-center justify-center transition-all duration-200 hover:scale-110 hover:shadow-lg group" aria-label="Facebook">
                        <i data-lucide="facebook" class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-primary-600 rounded-xl flex items-center justify-center transition-all duration-200 hover:scale-110 hover:shadow-lg group" aria-label="Twitter">
                        <i data-lucide="twitter" class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-primary-600 rounded-xl flex items-center justify-center transition-all duration-200 hover:scale-110 hover:shadow-lg group" aria-label="Instagram">
                        <i data-lucide="instagram" class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-primary-600 rounded-xl flex items-center justify-center transition-all duration-200 hover:scale-110 hover:shadow-lg group" aria-label="YouTube">
                        <i data-lucide="youtube" class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-primary-600 rounded-xl flex items-center justify-center transition-all duration-200 hover:scale-110 hover:shadow-lg group" aria-label="LinkedIn">
                        <i data-lucide="linkedin" class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm mb-4 flex items-center gap-2">
                    <i data-lucide="shopping-bag" class="w-4 h-4 text-primary-400"></i>
                    Quick Links
                </h4>
                <ul class="space-y-2.5">
                    <li><a href="?page=home" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Home
                    </a></li>
                    <li><a href="?page=shop" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Shop All
                    </a></li>
                    <li><a href="?page=shop&category=deals" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Today's Deals
                        <span class="px-1.5 py-0.5 bg-red-500 text-white text-[9px] font-bold rounded-full">SALE</span>
                    </a></li>
                    <li><a href="?page=shop&category=new-arrivals" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        New Arrivals
                    </a></li>
                    <li><a href="?page=shop&category=best-sellers" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Best Sellers
                    </a></li>
                    <li><a href="?page=profile" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        My Account
                    </a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm mb-4 flex items-center gap-2">
                    <i data-lucide="headphones" class="w-4 h-4 text-primary-400"></i>
                    Customer Service
                </h4>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Help Center
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Shipping Information
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Returns & Exchanges
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Order Tracking
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Contact Us
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        FAQ
                    </a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm mb-4 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-primary-400"></i>
                    Company
                </h4>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        About SmartShop
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        AI Technology
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Careers
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Blog
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Privacy Policy
                    </a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 flex items-center gap-1.5 group">
                        <i data-lucide="chevron-right" class="w-3 h-3 text-gray-600 group-hover:text-primary-400 transition-colors"></i>
                        Terms of Service
                    </a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 py-6 lg:py-8">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                    <p class="text-sm text-gray-500">
                        &copy; <span data-current-year></span> <span class="text-gray-400 font-medium">SmartShop</span>. All rights reserved.
                    </p>
                    <span class="hidden sm:inline text-gray-700">|</span>
                    <div class="flex items-center gap-4 text-xs text-gray-500">
                        <a href="#" class="hover:text-gray-300 transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-gray-300 transition-colors">Terms of Service</a>
                        <a href="#" class="hover:text-gray-300 transition-colors">Cookie Policy</a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5 text-xs text-gray-500">
                        <i data-lucide="shield" class="w-3.5 h-3.5 text-secondary-400"></i>
                        <span>Secure Checkout</span>
                    </div>
                    <div class="w-px h-4 bg-gray-800"></div>
                    <div class="flex items-center gap-1.5 text-xs text-gray-500">
                        <i data-lucide="credit-card" class="w-3.5 h-3.5 text-primary-400"></i>
                        <span>SSL Encrypted</span>
                    </div>
                    <div class="w-px h-4 bg-gray-800"></div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-5 bg-gray-800 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">VISA</span>
                        <span class="w-8 h-5 bg-gray-800 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">MC</span>
                        <span class="w-8 h-5 bg-gray-800 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">PP</span>
                        <span class="w-8 h-5 bg-gray-800 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">AMEX</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
