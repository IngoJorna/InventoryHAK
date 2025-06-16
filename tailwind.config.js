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
                'app-dark': '#0a0a0a',        // main background
                'app-gray': '#1a1a1a',        // card/container background
                'app-gray-light': '#2a2a2a',  // input backgrounds
                'app-gray-border': '#3a3a3a', // borders and dividers
                'app-text': '#f5f5f5',        // primary text
                'app-text-muted': '#a0a0a0',  // secondary text
                'app-accent': '#fbbf24',      // primary accent
                'app-accent-dark': '#f59e0b', // hover states
                'app-accent-light': '#fde047', // subtle highlights
            },
        },
    },

    plugins: [forms],
};
