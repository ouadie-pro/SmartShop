<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="?page=home" class="inline-flex items-center gap-2.5 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-600 to-secondary-500 rounded-xl flex items-center justify-center shadow-md">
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
                        <input type="text" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all" placeholder="John">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all" placeholder="Doe">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        <input type="email" class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all" placeholder="you@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="password" class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all" placeholder="Min. 8 characters">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-gray-700">Confirm Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="password" class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100 transition-all" placeholder="Repeat password">
                        </div>
                    </div>
                </div>

                <div class="flex items-start gap-3 mt-2">
                    <input type="checkbox" id="terms" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 mt-0.5">
                    <label for="terms" class="text-sm text-gray-600">
                        I agree to the <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">Terms of Service</a> and <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all mt-2">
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
                <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <i data-lucide="chrome" class="w-5 h-5"></i>
                    Google
                </button>
                <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <i data-lucide="github" class="w-5 h-5"></i>
                    GitHub
                </button>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Already have an account? 
                <a href="?page=login" class="text-primary-600 hover:text-primary-700 font-medium">Sign in</a>
            </p>
        </div>
    </div>
</div>
