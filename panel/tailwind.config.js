const colors = require('tailwindcss/colors');

/*
 * ---------------------------------------------------------------------------
 *  Nocturne — thème pour Pterodactyl Panel 1.15.x
 * ---------------------------------------------------------------------------
 *  Toute l'interface native de Pterodactyl s'appuie sur les échelles "gray" /
 *  "neutral" et "blue" / "primary". En les remplaçant ici, l'ensemble des
 *  composants (y compris ceux que le thème ne réécrit pas) adopte la palette
 *  bleu nuit du thème sans toucher à leur logique.
 *
 *  Les valeurs DOIVENT rester au format hexadécimal : certains graphiques
 *  passent ces couleurs à hexToRgba().
 * ---------------------------------------------------------------------------
 */

// Bleu nuit : 900 = le plus sombre (barre latérale), 800 = fond de page,
// 700 = cartes, 600 = surfaces secondaires, 500 = bordures / survols.
const night = {
    50: '#f3f4fb',
    100: '#e3e5f4',
    200: '#c5c9e6',
    300: '#9ca2cc',
    400: '#737aa9',
    500: '#3a4174',
    600: '#252b57',
    700: '#1a1e42',
    800: '#12152f',
    900: '#0c0e23',
};

// Indigo électrique : couleur d'accent principale (boutons, liens actifs…).
const indigo = {
    50: '#eef0ff',
    100: '#dfe3ff',
    200: '#c4cbff',
    300: '#a0a9fd',
    400: '#7d87f8',
    500: '#5d6af0',
    600: '#4a53e2',
    700: '#3d43c6',
    800: '#33389f',
    900: '#2e337e',
};

// Rose corail : accent secondaire (graphiques mémoire, statistiques…).
const coral = {
    50: '#fff1f4',
    100: '#ffe3ea',
    200: '#ffcbd8',
    300: '#fca5ba',
    400: '#f78aa6',
    500: '#f0708f',
    600: '#dc5276',
    700: '#b93b5f',
    800: '#9a3453',
    900: '#83304c',
};

module.exports = {
    content: ['./resources/scripts/**/*.{js,ts,tsx}'],
    theme: {
        extend: {
            fontFamily: {
                header: ['"IBM Plex Sans"', '"Roboto"', 'system-ui', 'sans-serif'],
            },
            colors: {
                black: '#070818',
                // "primary" et "neutral" sont dépréciés côté Pterodactyl mais encore
                // très utilisés : on les aligne sur les mêmes échelles.
                primary: indigo,
                blue: indigo,
                gray: night,
                neutral: night,
                cyan: indigo,
                accent: coral,
                pink: coral,
                // Déclarée explicitement : twin.macro embarque la palette de Tailwind v2.
                sky: colors.sky,
                green: colors.emerald,
                red: colors.rose,
                yellow: colors.amber,
            },
            fontSize: {
                '2xs': '0.625rem',
            },
            transitionDuration: {
                250: '250ms',
            },
            borderColor: (theme) => ({
                default: theme('colors.neutral.600', 'currentColor'),
            }),
            boxShadow: {
                glow: '0 0 0 1px rgba(93, 106, 240, 0.35), 0 8px 30px -8px rgba(93, 106, 240, 0.55)',
                card: '0 10px 30px -12px rgba(0, 0, 0, 0.55)',
            },
        },
    },
    plugins: [
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/forms')({
            strategy: 'class',
        }),
    ],
};
