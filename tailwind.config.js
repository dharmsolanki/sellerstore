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
                sans: ['"Inter Variable"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#effaf6',
                    100: '#d6f3e8',
                    200: '#b0e6d3',
                    300: '#7dd3b8',
                    400: '#48b998',
                    500: '#249d7e',
                    600: '#0e7c66',
                    700: '#0b6453',
                    800: '#0a5043',
                    900: '#093f35',
                },
            },
        },
    },

    plugins: [forms],
};