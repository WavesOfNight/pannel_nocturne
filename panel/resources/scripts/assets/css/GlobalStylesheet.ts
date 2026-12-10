import tw from 'twin.macro';
import { createGlobalStyle } from 'styled-components/macro';
// @ts-expect-error untyped font file
import font from '@fontsource-variable/ibm-plex-sans/files/ibm-plex-sans-latin-wght-normal.woff2';

export default createGlobalStyle`
    @font-face {
        font-family: 'IBM Plex Sans';
        font-style: normal;
        font-display: swap;
        font-weight: 100 700;
        src: url(${font}) format('woff2-variations');
        unicode-range: U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
    }

    :root {
        color-scheme: dark;
    }

    html {
        ${tw`bg-neutral-900`};
    }

    body {
        ${tw`font-sans text-neutral-200 antialiased`};
        letter-spacing: 0.01em;
        min-height: 100vh;
        background-color: #0e1028 !important;
        background-image:
            radial-gradient(1100px 520px at 0% -10%, rgba(93, 106, 240, 0.16), transparent 60%),
            radial-gradient(900px 480px at 100% 0%, rgba(240, 112, 143, 0.07), transparent 55%),
            radial-gradient(1200px 700px at 50% 120%, rgba(61, 67, 198, 0.12), transparent 60%);
        background-attachment: fixed;
    }

    ::selection {
        background: rgba(93, 106, 240, 0.45);
        color: #fff;
    }

    h1, h2, h3, h4, h5, h6 {
        ${tw`font-medium tracking-normal font-header text-neutral-50`};
    }

    p {
        ${tw`text-neutral-200 leading-snug font-sans`};
    }

    a {
        ${tw`transition-colors duration-150`};
    }

    form {
        ${tw`m-0`};
    }

    textarea, select, input, button, button:focus, button:focus-visible {
        ${tw`outline-none`};
    }

    input[type=number]::-webkit-outer-spin-button,
    input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield !important;
    }

    /* Barres de défilement fines et discrètes */
    * {
        scrollbar-width: thin;
        scrollbar-color: #3a4174 transparent;
    }

    ::-webkit-scrollbar {
        background: none;
        width: 10px;
        height: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background-color: #2b3163;
        border: 2px solid transparent;
        border-radius: 9999px;
        background-clip: content-box;
    }

    ::-webkit-scrollbar-thumb:hover {
        background-color: #3a4174;
    }

    ::-webkit-scrollbar-track-piece {
        margin: 4px 0;
    }

    ::-webkit-scrollbar-corner {
        background: transparent;
    }

    /*
     * Accessibilité : si le système demande moins d'animations (sous Windows, « Afficher les
     * animations » désactivé), les transitions deviennent instantanées et les effets décoratifs
     * en boucle (pulsations, squelettes de chargement) s'arrêtent. Les roues de chargement gardent
     * leur vitesse normale : raccourcir la durée d'une animation infinie la ferait clignoter très
     * vite au lieu de la calmer.
     */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }

        [class*='animate-pulse'],
        .nc-pulse {
            animation: none !important;
        }
    }
`;
