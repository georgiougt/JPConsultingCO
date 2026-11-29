<?php /** @var string $pageTitle */ ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="JP Consulting Co — relocation, residency and high-yield property for international buyers.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Sora', 'system-ui', 'sans-serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        /* White is the ground; ivory is the resting tile. */
                        ivory:  { 50: '#FDFBF5', 100: '#FAF5E9', 200: '#F1E9D6', 300: '#E4D8BD' },
                        forest: { 900: '#04301C', 700: '#00723A', 600: '#008443', 500: '#009B4D', 100: '#E4F4EB' },
                        tang:   { 600: '#E6B800', 500: '#FFCC00', 400: '#FFD733', 100: '#FFF6D6' },
                        ink:    { 900: '#0F1A14', 700: '#3A4741', 500: '#6B7871' },
                    },
                    borderRadius: { tile: '1.75rem' },
                    boxShadow: {
                        tile: '0 1px 2px rgba(15, 26, 20, .04), 0 12px 32px -18px rgba(15, 26, 20, .25)',
                        lift: '0 18px 44px -22px rgba(15, 26, 20, .35)',
                    },
                },
            },
        };
    </script>

    <style>
        body { -webkit-font-smoothing: antialiased; }

        /* Bento tiles: one shared resting state, varied only by fill. */
        .tile {
            border-radius: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .tile-hover:hover { transform: translateY(-3px); box-shadow: 0 18px 44px -22px rgba(15, 26, 20, .35); }

        /* Radio cards: the indicator sits deeper than a sibling selector reaches,
           so the checked state is wired up here rather than with peer-* classes. */
        input[type="radio"]:checked ~ span [data-radio-ring] { border-color: #009B4D; background-color: #009B4D; }
        input[type="radio"]:checked ~ span [data-radio-dot]  { background-color: #ffffff; }

        /* Wizard: only the active step panel is shown. */
        [data-step-panel] { display: none; }
        [data-step-panel].is-active { display: block; }

        [data-step-marker].is-done   .marker-dot { background-color: #FFCC00; color: #0F1A14; border-color: #FFCC00; }
        [data-step-marker].is-active .marker-dot { background-color: #009B4D; color: #ffffff; border-color: #009B4D; }
        [data-step-marker].is-active .marker-text,
        [data-step-marker].is-done   .marker-text { color: #0F1A14; }

        @media (prefers-reduced-motion: reduce) {
            .tile { transition: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="bg-white font-sans text-ink-900 antialiased">
