<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SmartShop - AI-Powered Modern E-Commerce Platform. Discover smart products powered by artificial intelligence.">
    <meta name="keywords" content="ecommerce, smart shop, ai shopping, online store">
    <meta name="theme-color" content="#1e1b4b">

    <title>SmartShop - <?= $pageTitle ?? 'AI-Powered E-Commerce' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        },
                        secondary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease forwards',
                        'slide-up': 'slideInUp 0.5s ease forwards',
                        'slide-right': 'slideInRight 0.4s ease forwards',
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-soft': 'pulse-soft 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideInRight: {
                            '0%': { opacity: '0', transform: 'translateX(20px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-8px)' },
                        },
                        'pulse-soft': {
                            '0%, 100%': { transform: 'scale(1)' },
                            '50%': { transform: 'scale(1.05)' },
                        },
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 4px 20px -6px rgba(0, 0, 0, 0.1)',
                        'elevated': '0 20px 40px -12px rgba(0, 0, 0, 0.15)',
                        'glow': '0 0 20px rgba(79, 70, 229, 0.15)',
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="assets/css/style.css">

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <script src="assets/js/utils/helpers.js"></script>
    <script src="assets/js/components/navbar.js"></script>
    <script src="assets/js/components/cart.js"></script>
    <script src="assets/js/components/chatbot.js"></script>
    <script src="assets/js/app.js"></script>
</head>
