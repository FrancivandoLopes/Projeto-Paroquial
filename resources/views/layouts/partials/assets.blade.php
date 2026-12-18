<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite('resources/css/app.css')
@else
    {{-- Modo sem build: Tailwind via CDN (serve para testar). Para produção rode "npm install && npm run build". --}}
    <script src="https://cdn.tailwindcss.com"></script>
    @verbatim
    <script>
        // Mantenha igual ao tailwind.config.js
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        marian: { 50: '#f0f4ff', 100: '#dde6fb', 200: '#bccbf5', 300: '#8fa5ea', 400: '#5b78d8', 500: '#2f4fbd', 600: '#183aa0', 700: '#0c2c8c', 800: '#062173', 900: '#041656', 950: '#020d38', DEFAULT: '#062173' },
                        gold: { 50: '#fdf9e6', 100: '#faf0bd', 200: '#f5e17f', 300: '#efd03f', 400: '#e6bf1c', 500: '#d9af0d', 600: '#b38b09', 700: '#876609', 800: '#6f510e', 900: '#5d4311', DEFAULT: '#d9af0d' },
                        cream: '#fbf8f1'
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Source Sans 3"', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif']
                    }
                }
            }
        };
    </script>
    @endverbatim
@endif

<link rel="stylesheet" href="{{ asset('css/portal.css') }}">
