/*
 * ---------------------------------------------------------------------------
 *  Nocturne — configuration du thème
 * ---------------------------------------------------------------------------
 *  C'est le SEUL fichier à modifier pour personnaliser le thème. Après toute
 *  modification, recompile les assets (voir README) :
 *
 *      yarn build:production
 *
 *  Astuce : le logo est un simple fichier (public/nocturne/logo.png). Pour le
 *  changer, remplace ce fichier par le tien : AUCUNE recompilation nécessaire.
 * ---------------------------------------------------------------------------
 */

export type ThemeLanguage = 'fr' | 'en';

export interface ThemeConfig {
    /** Langue des libellés ajoutés par le thème (menu, fil d'Ariane, tableau de bord…). */
    language: ThemeLanguage;

    brand: {
        /** Nom de la marque (texte alternatif du logo, invite de la console…). Vide = nom du panel (Admin > Settings). */
        name: string;
        /**
         * Adresse du logo. Par défaut : public/nocturne/logo.png, servi à l'adresse /nocturne/logo.png.
         * Laisser vide pour un monogramme généré automatiquement à partir du nom.
         */
        logoUrl: string;
        /**
         * 'full' : logo horizontal qui contient déjà le nom → affiché seul, en grand.
         * 'icon' : petit logo carré → affiché dans une pastille, avec le nom écrit à côté.
         */
        logoStyle: 'full' | 'icon';
    };

    /** Lien externe affiché dans la barre du haut (ex. ton site vitrine). Laisser url vide pour le masquer. */
    website: {
        url: string;
        label: string;
    };

    sidebar: {
        /** Affiche la liste "Accès rapide" de tes serveurs dans la barre latérale. */
        showServerShortcuts: boolean;
        /** Nombre maximum de serveurs listés dans l'accès rapide. */
        serverShortcutsLimit: number;
    };

    footer: {
        /** Mention de copyright en pied de page : « © 2026 Sata », cliquable vers url. */
        copyright: {
            name: string;
            url: string;
            /** Année de départ facultative : 2020 affichera « © 2020 - 2026 ». 0 = année en cours seulement. */
            since: number;
        };
        /** Texte additionnel affiché sous le copyright (laisser vide pour rien afficher). */
        text: string;
    };
}

const config: ThemeConfig = {
    language: 'fr',

    brand: {
        name: 'Sata',
        logoUrl: '/nocturne/logo.png',
        logoStyle: 'full',
    },

    website: {
        url: 'https://sata-system.com',
        label: 'sata-system.com',
    },

    sidebar: {
        showServerShortcuts: true,
        serverShortcutsLimit: 6,
    },

    footer: {
        copyright: {
            name: 'Sata',
            url: 'https://sata-system.com',
            since: 0,
        },
        text: '',
    },
};

export default config;
