<?php
$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'shop', 'product', 'cart', 'checkout', 'login', 'register', 'profile'];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

$pageTitles = [
    'home' => 'AI-Powered E-Commerce',
    'shop' => 'Browse Products',
    'product' => 'Product Details',
    'cart' => 'Shopping Cart',
    'checkout' => 'Checkout',
    'login' => 'Sign In',
    'register' => 'Create Account',
    'profile' => 'My Profile',
];
$pageTitle = $pageTitles[$page] ?? 'SmartShop';

include 'components/layout/head.php';
?>
<body class="antialiased">
    <div class="min-h-screen flex flex-col">
        <?php include 'components/navbar.php'; ?>

        <main class="flex-1">
            <?php
            $pageFile = "pages/{$page}.php";
            if (file_exists($pageFile)) {
                include $pageFile;
            } else {
                echo '<div class="max-w-7xl mx-auto px-4 py-20 text-center">
                    <i data-lucide="file-question" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Page Not Found</h1>
                    <p class="text-gray-500">The page you\'re looking for doesn\'t exist.</p>
                    <a href="?page=home" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
                    </a>
                </div>';
            }
            ?>
        </main>

        <?php include 'components/footer.php'; ?>
        <?php include 'components/chatbot.php'; ?>
    </div>

    <?php if (in_array($page, ['login', 'register'])): ?>
    <style>
        .chatbot-toggle { display: none !important; }
        #chatbot-toggle { display: none !important; }
    </style>
    <?php endif; ?>
</body>
</html>
