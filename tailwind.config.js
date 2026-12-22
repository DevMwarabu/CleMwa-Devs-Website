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
