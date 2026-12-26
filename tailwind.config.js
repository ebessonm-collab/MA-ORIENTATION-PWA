import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './app/Livewire/**/*.php',
        './vendor/livewire/livewire/src/Features/SupportPagination/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    DEFAULT: '#142B4A',
                    800: '#142B4A',
                    900: '#0E1F36',
                },
                brand: {
                    DEFAULT: '#2563EB',
                    600: '#2563EB',
                    700: '#2C59CB',
                },
                canvas: '#F5F7FB',
                mint: '#E5F8F7',
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.04)',
            },
        },
    },
    plugins: [
        forms,
    ],
};
