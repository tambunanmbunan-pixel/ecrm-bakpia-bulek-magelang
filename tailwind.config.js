import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                brand: {
                    primary: '#8B4513',
                    secondary: '#A0522D',
                    dark: '#5C2D0C',
                    cream: '#FDF8F2',
                    surface: '#F7EFE5',
                    soft: '#F5E6D3',
                    border: '#E6D5C3',
                },
                variant: {
                    mung: '#2E7D32',
                    purple: '#6A1B9A',
                },
                tailadmin: {
                    sidebar: '#1C2434',
                    canvas: '#F1F5F9',
                    stroke: '#E2E8F0',
                    ink: '#0F172A',
                },
            },
        },
    },
    plugins: [],
};
