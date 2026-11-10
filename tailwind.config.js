import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const primary = {
    50: '#F3F6F2',
    100: '#E8EFE9',
    200: '#C9D8CD',
    500: '#8EAA98',
    700: '#527D65',
    800: '#355B48',
    900: '#294638',
};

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
                primary,
                canvas: '#F5F5F3',
                line: '#E5E9E4',
                ink: { DEFAULT: '#26332C', soft: '#5C6961', muted: '#64716A' },

                // ALIAS SEMENTARA selama migrasi: halaman lama yang masih memakai kelas "indigo"
                // otomatis tampil dengan warna sage. Dihapus di bagian 5.
                indigo: {
                    50: primary[50],
                    100: primary[100],
                    200: primary[200],
                    300: primary[200],
                    400: primary[500],
                    500: primary[700],
                    600: primary[800],
                    700: primary[900],
                    800: primary[900],
                    900: primary[900],
                },
            },
            boxShadow: {
                card: '0 4px 20px -4px rgba(0, 0, 0, 0.02)',
            },
        },
    },

    plugins: [forms],
};