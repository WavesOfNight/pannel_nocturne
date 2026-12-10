// Divers : langue par défaut de l'interface, connexion temps réel, accessibilité.
const S = 'resources/scripts/';

module.exports = {
    // Charge les traductions françaises (resources/lang/fr) avec repli sur l'anglais.
    [S + 'i18n.ts']: [["        lng: 'en',\n", "        lng: 'fr',\n"]],
    [S + 'components/server/WebsocketHandler.tsx']: [
        [
            "'Failed to connect to websocket instance after multiple attempts: try refreshing the page.'",
            "'Impossible de se connecter au serveur après plusieurs tentatives : essaie de recharger la page.'",
        ],
        [
            "'There was an error validating the credentials provided for the websocket. Please refresh the page.'",
            "'Les identifiants de connexion temps réel n’ont pas pu être validés. Recharge la page.'",
        ],
        [
            '                                    We&apos;re having some trouble connecting to your server, please wait...\n',
            '                                    Connexion à ton serveur en cours, merci de patienter…\n',
        ],
    ],
    [S + 'components/nocturne/Breadcrumbs.tsx']: [["aria-label={'Breadcrumb'}", "aria-label={'Fil d’Ariane'}"]],
};
