/*
 * ---------------------------------------------------------------------------
 *  Nocturne — configuration du thème
 * ---------------------------------------------------------------------------
 *  C'est le SEUL fichier à modifier pour personnaliser le thème. Après toute
 *  modification, recompile les assets (voir README) :
 *
 *      yarn build:production
 * ---------------------------------------------------------------------------
 */

export type ThemeLanguage = 'fr' | 'en';

export interface ThemeConfig {
    /** Langue des libellés ajoutés par le thème (menu, fil d'Ariane, tableau de bord…). */
    language: ThemeLanguage;

    brand: {
        /** Nom affiché à côté du logo. Laisser vide pour utiliser le nom du panel (Admin > Settings). */
        name: string;
        /**
         * URL d'une image de logo (ex. '/assets/nocturne/logo.png' placé dans public/assets/nocturne/).
         * Laisser vide pour un monogramme généré automatiquement à partir du nom.
         */
        logoUrl: string;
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
        /** Texte additionnel affiché sous le copyright (laisser vide pour rien afficher). */
        text: string;
    };
}

const config: ThemeConfig = {
    language: 'fr',

    brand: {
        name: '',
        logoUrl: '',
    },

    website: {
        url: '',
        label: 'Notre site',
    },

    sidebar: {
        showServerShortcuts: true,
        serverShortcutsLimit: 6,
    },

    footer: {
        text: '',
    },
};

export default config;
