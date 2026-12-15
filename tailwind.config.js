import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: {
                    DEFAULT: '#111111',
                    muted: '#6B7280',
                    subtle: '#9CA3AF',
                },
                warmcard: {
                    DEFAULT: '#F7F5F0',
                    border: '#ECEAE3',
                },
                butter: {
                    DEFAULT: '#FCE172',
                    hover: '#F8D754',
                    soft: '#FFF9DF',
                },
                periwinkle: {
                    DEFAULT: '#8C7CF6',
                    dark: '#7563EE',
                    soft: '#F2F0FF',
                },
                freshlime: {
                    DEFAULT: '#C6FA7A',
                    soft: '#F1FDE0',
                },
            },
            boxShadow: {
                soft: '0 10px 30px -10px rgba(17, 17, 17, 0.08), 0 2px 6px rgba(17, 17, 17, 0.03)',
                'soft-hover': '0 22px 44px -16px rgba(17, 17, 17, 0.14), 0 6px 14px rgba(17, 17, 17, 0.05)',
                mockup: '0 28px 65px -24px rgba(17, 17, 17, 0.14), 0 4px 16px rgba(17, 17, 17, 0.04)',
                'float-nav': '0 14px 36px -6px rgba(17, 17, 17, 0.12), 0 2px 8px rgba(17, 17, 17, 0.05)',
            },
        },
    },

    plugins: [forms],
};
