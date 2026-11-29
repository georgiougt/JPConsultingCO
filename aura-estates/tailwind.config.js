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
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['"Playfair Display"', 'Georgia', 'serif'],
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
            colors: {
                sand:  { 50: '#fbf9f5', 100: '#f5f0e6', 200: '#e9dfcc', 300: '#d8c8a8' },
                brand: { 600: '#c2872a', 700: '#a06f1f' },
            },
            letterSpacing: { widest: '0.28em' },
            transitionDuration: { 400: '400ms', 600: '600ms' },
        },
    },
    plugins: [],
};
