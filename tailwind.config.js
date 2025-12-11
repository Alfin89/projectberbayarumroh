const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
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
                primary: '#22C55E', // green-500
                secondary: '#F59E0B', // amber-500
                accent: '#10B981', // emerald-500
                neutral: '#6B7280', // gray-500
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
