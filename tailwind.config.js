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
                    DEFAULT: '#124680',
                    700: '#0D3563',
                    800: '#124680',
                    900: '#0F2D54',
                    950: '#0E335E',
                },
                brand: {
                    DEFAULT: '#124680',
                    600: '#124680',
                    700: '#0D3563',
                },
                accent: {
                    DEFAULT: '#EC7A00',
                    600: '#EC7A00',
                    700: '#D46B00',
                    50: '#FFF4E6',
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
