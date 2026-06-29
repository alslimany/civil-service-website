import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['DIN Next LT Arabic', 'Tajawal', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    900: '#145463',
                    700: '#4080AB',
                    500: '#59A694',
                    DEFAULT: '#145463',
                },
                primary: {
                    DEFAULT: '#145463',
                    700: '#0f3b44',
                    500: '#2a6b73',
                    300: '#7fa6a9',
                    100: '#eaf6f6',
                },
                accent: {
                    DEFAULT: '#59A694',
                    200: '#a9d9ca',
                    100: '#e6f4ef',
                },
                accent2: {
                    DEFAULT: '#4080AB',
                    700: '#2f6390',
                    200: '#bfd9ea',
                    100: '#e6f0f6',
                },
            },
        },
    },

    plugins: [forms],
};
