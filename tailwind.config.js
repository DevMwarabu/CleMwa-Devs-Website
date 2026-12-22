import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/**/*.php',
        './resources/js/**/*.jsx',
        './resources/js/**/*.tsx',
        './resources/js/**/*.ts',
        './resources/js/**/*.js',
    ],

    safelist: [
        // Dynamic color classes used in blade loops
        { pattern: /^(bg|text|border|from|to|ring|hover:bg|hover:text|hover:border)-(sky|violet|emerald|orange|teal|indigo|fuchsia|red|yellow|green|blue|purple|pink)-(100|200|300|400|500|600|700|800|900)$/ },
        { pattern: /^(bg|text|border|from|to)-(sky|violet|emerald|orange|teal|indigo|fuchsia|red)-(400|500)\/(10|20|30|50)$/ },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Tokens for the testimonial globe (values in resources/css/app.css).
                background: 'rgb(var(--tg-bg) / <alpha-value>)',
                foreground: 'rgb(var(--tg-fg) / <alpha-value>)',
                card: { DEFAULT: 'rgb(var(--tg-card) / <alpha-value>)', foreground: 'rgb(var(--tg-fg) / <alpha-value>)' },
                muted: { DEFAULT: 'rgb(var(--tg-muted) / <alpha-value>)', foreground: 'rgb(var(--tg-muted-fg) / <alpha-value>)' },
                border: 'rgb(var(--tg-border) / <alpha-value>)',
                ring: 'rgb(var(--tg-ring) / <alpha-value>)',
                chart: {
                    1: 'rgb(var(--tg-chart-1) / <alpha-value>)',
                    2: 'rgb(var(--tg-chart-2) / <alpha-value>)',
                    3: 'rgb(var(--tg-chart-3) / <alpha-value>)',
                    4: 'rgb(var(--tg-chart-4) / <alpha-value>)',
                    5: 'rgb(var(--tg-chart-5) / <alpha-value>)',
                },
                // Primary - dark backgrounds
                primary: {
                    400: '#1a1a2e',
                    500: '#0B0B0F',
                    600: '#050507',
                },
                // Accent - monochrome (minimal redesign): buttons/links render in slate
                accent: {
                    300: '#cbd5e1',
                    400: '#64748b',
                    500: '#0f172a',
                    600: '#334155',
                    700: '#0f172a',
                },
                // Accent2 - monochrome secondary
                accent2: {
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#334155',
                    600: '#1e293b',
                },
            },
            animation: {
                aurora: 'aurora 15s ease-in-out infinite alternate',
                logos: 'logos 30s linear infinite',
            },
            keyframes: {
                logos: {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                aurora: {
                    '0%': { transform: 'translate(0%, 0%) scale(1)', opacity: '0.2' },
                    '33%': { transform: 'translate(5%, -5%) scale(1.1)', opacity: '0.3' },
                    '66%': { transform: 'translate(-3%, 3%) scale(0.95)', opacity: '0.25' },
                    '100%': { transform: 'translate(2%, -2%) scale(1.05)', opacity: '0.2' },
                },
            },
            backdropBlur: {
                xs: '2px',
            },
        },
    },

    plugins: [
        forms,
        // Glass utility
        function ({ addUtilities }) {
            addUtilities({
                '.glass': {
                    background: 'var(--glass-bg, rgba(255, 255, 255, 0.04))',
                    'backdrop-filter': 'blur(12px)',
                    '-webkit-backdrop-filter': 'blur(12px)',
                },
                '.glass-dark': {
                    background: 'var(--glass-dark-bg, rgba(0, 0, 0, 0.3))',
                    'backdrop-filter': 'blur(12px)',
                    '-webkit-backdrop-filter': 'blur(12px)',
                },
            });
        },
    ],
};
