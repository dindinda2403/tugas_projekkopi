import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/View/Pages/**/*.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                coffee: {
                    light: '#FDFBF7',  // Background putih gading
                    brand: '#B06138',  // Cokelat splash screen
                    dark: '#5C2D12',   // Cokelat tua untuk tombol/teks
                    gray: '#E6E4E0',   // Abu-abu untuk placeholder input
                }
            }
        },
    },
    plugins: [],
};
