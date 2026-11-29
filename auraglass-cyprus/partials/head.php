<?php
/**
 * AuraGlass Cyprus — <head> Partial
 * Configures Tailwind CDN with white, gold, and Mediterranean design tokens.
 */

declare(strict_types=1);

$title       = $pageTitle ?? 'JP Consulting Co — Cyprus Luxury Residences & PropTech Portal';
$description = $pageDescription ?? 'Discover verified luxury apartments and coastal villas for sale and rent across Cyprus with JP Consulting Co. Powered by modern glassmorphic search, real-time filters, and district investment intelligence.';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title); ?></title>
    <meta name="description" content="<?= e($description); ?>">

    <!-- OpenGraph & Social Cards -->
    <meta property="og:title" content="<?= e($title); ?>">
    <meta property="og:description" content="<?= e($description); ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=630">
    <meta name="theme-color" content="#ffffff">

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        gold: {
                            DEFAULT: '#d4af37',
                            light: '#fef3c7',
                            50: '#fffdf5',
                            100: '#fef9c3',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            rich: '#c59b27',
                        },
                        mediterranean: {
                            DEFAULT: '#0284c7',
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            navy: '#0c4a6e',
                        },
                        glass: {
                            white: 'rgba(255, 255, 255, 0.85)',
                            card: 'rgba(255, 255, 255, 0.88)',
                            border: 'rgba(255, 255, 255, 0.95)',
                        }
                    },
                    backdropBlur: {
                        xs: '2px',
                        '3xl': '32px',
                    },
                    boxShadow: {
                        'glass-sm': '0 8px 30px -5px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 1)',
                        'glass-lg': '0 20px 45px -10px rgba(15, 23, 42, 0.1), inset 0 1px 2px rgba(255, 255, 255, 1)',
                        'glow-gold': '0 0 25px rgba(212, 175, 55, 0.45)',
                        'glow-azure': '0 0 25px rgba(2, 132, 199, 0.35)',
                    }
                }
            }
        };
    </script>

    <!-- Custom Glass Stylesheet -->
    <link rel="stylesheet" href="./assets/glass.css">
</head>
<body class="bg-stone-50 text-slate-800 font-sans antialiased selection:bg-amber-400 selection:text-slate-900 min-h-screen relative overflow-x-hidden">

    <!-- Ambient Sunlit Blurred Gradient Mesh Background -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
        <!-- Sun-Gold Glow Orb Top Right -->
        <div class="absolute -top-40 -right-40 w-[650px] h-[650px] rounded-full bg-amber-400/20 blur-[130px] orb-animate-1"></div>
        <!-- Mediterranean Azure Orb Center Left -->
        <div class="absolute top-[35%] -left-48 w-[650px] h-[650px] rounded-full bg-sky-400/15 blur-[150px] orb-animate-2"></div>
        <!-- Warm Champagne Orb Bottom Right -->
        <div class="absolute -bottom-48 right-12 w-[700px] h-[700px] rounded-full bg-yellow-300/20 blur-[140px] orb-animate-3"></div>
        <!-- Subtle warm texture dots overlay -->
        <div class="absolute inset-0 bg-[radial-gradient(#00000006_1px,transparent_1px)] [background-size:24px_24px] opacity-70"></div>
    </div>
