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
            colors: {
                'ibrsp-dark': '#00192D',
                'ibrsp-slate': '#003459',
                'ibrsp-light': '#F8FAFC',
                'ibrsp-badge': '#E2E8F0',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            backgroundImage: {
                'gradient-cards': 'linear-gradient(to bottom right, var(--tw-gradient-from), var(--tw-gradient-to))',
            }
        },
    },

    plugins: [forms],
};
