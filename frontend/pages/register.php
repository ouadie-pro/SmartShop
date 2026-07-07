<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8" data-animate="animate-fade-in">
            <a href="?page=home" class="inline-flex items-center gap-2.5 mb-6 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-600 to-secondary-500 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all">
                    <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-primary-800 to-primary-600 bg-clip-text text-transparent">Smart<span class="text-secondary-600">Shop</span></span>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Create your account</h1>
            <p class="text-gray-500 mt-1">Join thousands of smart shoppers</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-8" data-animate="animate-fade-in">
            <div class="flex items-center gap-2 bg-secondary-50 text-secondary-700 text-sm p-3 rounded-xl mb-6">
                <i data-lucide="gift" class="w-5 h-5 flex-shrink-0"></i>
                <p>Sign up today and get <strong>10% off</strong> your first order!</p>
            </div>

            <form class="space-y-4" onsubmit="event.preventDefault(); Helpers.showToast('Account created! Welcome to SmartShop.', 'success');">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i data-lucide="user" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                            <input type="text" placeholder="John"
                                   class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" placeholder="Doe"
                               class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                        <input type="email" placeholder="you@example.com"
                               class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                            <input type="password" placeholder="Min. 8 characters" id="reg-password"
                                   class="w-full pl-10 pr-10 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            <button type="button" onclick="const i = document.getElementById('reg-password'); i.type = i.type === 'password' ? 'text' : 'password'; this.querySelector('i').setAttribute('data-lucide', i.type === 'password' ? 'eye' : 'eye-off'); lucide.createIcons();"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <div class="h-1 w-full bg-red-200 rounded-full"></div>
                            <div class="h-1 w-full bg-gray-200 rounded-full"></div>
                            <div class="h-1 w-full bg-gray-200 rounded-full"></div>
                            <span class="text-[10px] text-red-500 font-medium ml-1">Weak</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Confirm Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                            <input type="password" placeholder="Repeat password" id="reg-confirm"
                                   class="w-full pl-10 pr-10 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100/50 transition-all outline-none">
                            <button type="button" onclick="const i = document.getElementById('reg-confirm'); i.type = i.type === 'password' ? 'text' : 'password'; this.querySelector('i').setAttribute('data-lucide', i.type === 'password' ? 'eye' : 'eye-off'); lucide.createIcons();"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-start gap-3 mt-2">
                    <input type="checkbox" id="terms"
                           class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 mt-0.5 cursor-pointer">
                    <label for="terms" class="text-sm text-gray-600 cursor-pointer">
                        I agree to the <a href="#" class="text-primary-600 hover:text-primary-700 font-medium transition-colors">Terms of Service</a> and <a href="#" class="text-primary-600 hover:text-primary-700 font-medium transition-colors">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all text-sm mt-2">
                    <i data-lucide="user-plus" class="w-4 h-4 inline mr-2"></i>
                    Create Account
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-400">or sign up with</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition-all">
                    <i data-lucide="chrome" class="w-5 h-5 text-gray-500"></i>
                    Google
                </button>
                <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition-all">
                    <i data-lucide="github" class="w-5 h-5 text-gray-500"></i>
                    GitHub
                </button>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Already have an account?
                <a href="?page=login" class="text-primary-600 hover:text-primary-700 font-medium transition-colors">Sign in</a>
            </p>
        </div>
    </div>
</div>