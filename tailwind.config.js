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
                'ibrsp-dark': '#293D2B',
                'ibrsp-slate': '#43583D',
                'ibrsp-light': '#F6F8F4',
                'ibrsp-badge': '#DCE3D9',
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
