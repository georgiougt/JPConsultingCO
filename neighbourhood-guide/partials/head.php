<?php /** @var string $pageTitle */ ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="JP Consulting Co — an honest guide to where to live in Cyprus, area by area, before you look at a single listing.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Fraunces', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        paper: { 50: '#fdfcfa', 100: '#f6f3ed', 200: '#e8e2d6' },
                        ink:   { 900: '#1f2421', 700: '#3d4642', 500: '#6b756f' },
                        sea:   { 700: '#0d5f74', 600: '#12768f', 500: '#1a93b0', 100: '#e2f1f5' },
                        clay:  { 500: '#c4703f' },
                    },
                    transitionDuration: { 400: '400ms' },
                },
            },
        };
    </script>

    <style>
        body { -webkit-font-smoothing: antialiased; }

        /* Fraunces is a variable face — soften its optical size for long headings. */
        .font-display { font-variation-settings: 'SOFT' 30, 'WONK' 1; }

        /* Area cards fade out rather than vanish when the lifestyle filter excludes them. */
        [data-area] { transition: opacity .3s ease, transform .3s ease; }
        [data-area][hidden] { display: none; }

        .reveal { opacity: 0; transform: translateY(20px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: none; }

        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="bg-paper-50 font-sans text-ink-900 antialiased">
