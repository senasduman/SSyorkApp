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
                // Direction A: poster serif for titles, typewritten credits.
                display: ['"Instrument Serif"', 'Georgia', 'serif'],
                serif: ['Newsreader', 'Georgia', 'serif'],
                sans: ['Archivo', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
                // Direction C: documents.
                type: ['"Courier Prime"', 'Courier', 'monospace'],
                hand: ['Caveat', 'cursive'],
            },
            colors: {
                paper: {
                    DEFAULT: '#F2EAD9',
                    2: '#E7DCC6',
                    3: '#F4F1E8',
                    4: '#FBF8F1',
                },
                ink: {
                    DEFAULT: '#171512',
                    soft: '#3A352D',
                    muted: '#6B6355',
                    faint: '#9A9080',
                    // legacy ramp kept dark so late-era dark patches stay visible
                    950: '#07080b',
                    900: '#0b0d11',
                    850: '#0f1217',
                    800: '#141821',
                    750: '#181d27',
                    700: '#1f2531',
                },
                rust: {
                    DEFAULT: '#C4552D',
                    dark: '#8F3A19',
                    soft: '#EDC3AF',
                    wash: '#F3DDD0',
                },
                mustard: {
                    DEFAULT: '#D9A62E',
                    dark: '#9A7414',
                    soft: '#F0DFAC',
                },
                moss: {
                    DEFAULT: '#2E4034',
                    soft: '#C9D3C7',
                },
                clay: {
                    DEFAULT: '#A63D3D',
                    soft: '#E3B9B3',
                },
                prussian: {
                    DEFAULT: '#2F5D7C',
                    soft: '#B6CBD8',
                },
                stamp: '#9E3B32',
                archive: '#33566B',
                brand: {
                    50: '#eef7fc',
                    100: '#d6ecf7',
                    200: '#b3dcf0',
                    300: '#7ec3e3',
                    400: '#4aa3cf',
                    500: '#2f83ae',
                    600: '#286d93',
                    700: '#245878',
                    800: '#234a64',
                    900: '#223f55',
                    950: '#16293a',
                },
                coral: {
                    50: '#fdf5f2',
                    100: '#fbe9e2',
                    200: '#f7d2c5',
                    300: '#f1b29c',
                    400: '#ea8d6c',
                    500: '#df6f4a',
                    600: '#c95835',
                    700: '#a8462a',
                    800: '#8a3b26',
                    900: '#723424',
                    950: '#3e1810',
                },
            },
            borderRadius: {
                DEFAULT: '2px',
                none: '0',
                sm: '2px',
                md: '2px',
                lg: '2px',
                xl: '2px',
                '2xl': '2px',
                '3xl': '3px',
                full: '9999px',
            },
            boxShadow: {
                // No glows. Depth comes from printed layers.
                sleeve: '7px 7px 0 0 #E7DCC6, 8px 8px 0 0 rgba(23,21,18,0.22)',
                paper: '4px 4px 0 0 rgba(23,21,18,0.14)',
                stamp: '2px 2px 0 0 rgba(23,21,18,0.10)',
                none: 'none',
            },
            keyframes: {
                equalizer: {
                    '0%, 100%': { height: '20%' },
                    '50%': { height: '100%' },
                },
            },
            animation: {
                equalizer: 'equalizer 0.9s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
