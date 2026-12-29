/**
 * Tailwind configuration — the theme that was previously inlined in
 * partials/head.php as a Play-CDN config object. Kept on v3 so the built CSS
 * matches what the CDN was generating and the design does not shift.
 */
module.exports = {
    content: [
        './*.php',
        './partials/**/*.php',
        './admin/**/*.php',
        './src/**/*.php',
        './assets/app.js',
        './assets/admin-media.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                // Playfair has no Greek; the second face carries Greek only (see
                // the @font-face rules in assets/tailwind.src.css).
                display: ['"Playfair Display"', '"Noto Serif Display"', 'Georgia', 'serif'],
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
            colors: {
                sand:  { 50: '#fbf9f5', 100: '#f5f0e6', 200: '#e9dfcc', 300: '#d8c8a8' },
                // 500 is decoration only. Text and buttons use 600 or 700, which
                // pass WCAG AA on white and stone-50; on sand-100 use 700, and
                // on dark panels sand-300.
                brand: { 500: '#c2872a', 600: '#946619', 700: '#7a5313' },
            },
            // Display sizes carry their own line height: Tailwind's is 1 from
            // 5xl up, which wins over leading-* at every breakpoint and lets
            // Greek accents and Cyrillic descenders touch.
            fontSize: {
                '4xl': ['2.25rem', { lineHeight: '1.2' }],
                '5xl': ['3rem', { lineHeight: '1.15' }],
                '6xl': ['3.75rem', { lineHeight: '1.12' }],
                '7xl': ['4.5rem', { lineHeight: '1.08' }],
            },
            letterSpacing: { widest: '0.28em' },
            transitionDuration: { 400: '400ms', 600: '600ms' },
        },
    },
    plugins: [],
};
