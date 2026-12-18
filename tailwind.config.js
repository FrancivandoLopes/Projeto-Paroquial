/** @type {import('tailwindcss').Config} */
// ATENÇÃO: a paleta e as fontes abaixo também aparecem em
// resources/views/layouts/partials/assets.blade.php (modo sem build, via CDN).
// Se alterar aqui, altere lá também.
export default {
    content: [
        './resources/**/*.blade.php',
        './app/**/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './public/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Azul mariano (#062173)
                marian: {
                    50: '#f0f4ff',
                    100: '#dde6fb',
                    200: '#bccbf5',
                    300: '#8fa5ea',
                    400: '#5b78d8',
                    500: '#2f4fbd',
                    600: '#183aa0',
                    700: '#0c2c8c',
                    800: '#062173',
                    900: '#041656',
                    950: '#020d38',
                    DEFAULT: '#062173',
                },
                // Dourado (#D9AF0D)
                gold: {
                    50: '#fdf9e6',
                    100: '#faf0bd',
                    200: '#f5e17f',
                    300: '#efd03f',
                    400: '#e6bf1c',
                    500: '#d9af0d',
                    600: '#b38b09',
                    700: '#876609',
                    800: '#6f510e',
                    900: '#5d4311',
                    DEFAULT: '#d9af0d',
                },
                cream: '#fbf8f1',
            },
            fontFamily: {
                serif: ['"Playfair Display"', 'Georgia', 'serif'],
                sans: ['"Source Sans 3"', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
