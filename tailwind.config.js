import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'itc-blue-dark': '#003366',
                'itc-blue-accent': '#0055a4',
                'itc-red-accent': '#9d2449',
                'itc-gray-bg': '#f4f7f6',
            }
        },
    },

    plugins: [forms],
};
