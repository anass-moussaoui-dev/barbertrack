import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/js/**/*.vue',
        './resources/views/**/*.blade.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Main gold palette
                gold: {
                    DEFAULT: '#d09d65', // main gold
                    50: '#fdfaf5',
                    100: '#fbf4ea',
                    200: '#f5e6cc',
                    300: '#eed3a9',
                    400: '#dfb882',
                    500: '#d09d65',
                    600: '#b8854d',
                    700: '#96683b',
                    800: '#7a5330',
                    900: '#64442a',
                    950: '#352215',
                },
                // Complementary neutrals
                stone: {
                    DEFAULT: '#78716c',
                    50: '#fafaf9',
                    100: '#f5f5f4',
                    200: '#e7e5e4',
                    300: '#d6d3d1',
                    400: '#a8a29e',
                    500: '#78716c',
                    600: '#57534e',
                    700: '#44403c',
                    800: '#292524',
                    900: '#1c1917',
                    950: '#0c0a09',
                },
                // Warm accent colors
                bronze: {
                    DEFAULT: '#c17a45',
                    50: '#fdf8f3',
                    100: '#f7ede4',
                    200: '#eed6c4',
                    300: '#e2b895',
                    400: '#d39666',
                    500: '#c17a45',
                    600: '#a36238',
                    700: '#834c30',
                    800: '#6b3e29',
                    900: '#583425',
                    950: '#301a12',
                },
                // Cool accents for contrast
                slate: {
                    DEFAULT: '#64748b',
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                    950: '#020617',
                },
            },
        },
    },
    plugins: [],
};
