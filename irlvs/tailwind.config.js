import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        // BLUE
        'bg-gradient-to-br', 'from-sky-500', 'via-blue-500', 'to-indigo-600',

        // GREEN
        'from-emerald-400', 'via-emerald-500', 'to-teal-600',

        // RED
        'from-rose-400', 'via-pink-500', 'to-red-600',

        // PURPLE
        'from-violet-500', 'via-purple-500', 'to-indigo-600',

        // EFFECT
        'bg-white/10', 'blur-3xl'
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};