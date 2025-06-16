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
                // Global color scheme
                'app': {
                    'bg-dark': '#1f2937',        // Dark gray background
                    'bg-light': '#374151',       // Lighter gray for components
                    'bg-lighter': '#4b5563',     // Even lighter gray for sub-components
                    'text': '#ffffff',           // White text
                    'text-muted': '#d1d5db',     // Muted white text
                    'accent': '#fbbf24',         // Yellow accent
                    'accent-hover': '#f59e0b',   // Darker yellow for hover
                    'accent-dark': '#d97706',    // Even darker yellow for active states
                }
            },
        },
    },

    plugins: [forms],
};
