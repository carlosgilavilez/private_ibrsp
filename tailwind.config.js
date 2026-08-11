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
                'brand-dark-blue': 'rgba(0, 25, 45, 0.95)',
                'brand-light-grayish-blue': 'rgba(0, 52, 89, 0.17)',
                'brand-slate-blue': 'rgba(0, 52, 89, 0.6)',
                'brand-soft-gray': '#F9FAFB', // Gris extremadamente suave para fondos
                'brand-soft-silver': '#E2E8F0', // Plata suave para iconos
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            backgroundImage: {
                'gradient-elegant': 'linear-gradient(135deg, rgba(0, 25, 45, 0.95) 0%, rgba(0, 52, 89, 0.6) 100%)',
            }
        },
    },

    plugins: [forms],
};
