// Espace « Mon compte » : profil, mot de passe, e-mail, double authentification, clés API et SSH, activité, recherche.
const D = 'resources/scripts/components/dashboard/';
const DATE_IMPORT = ["import { format } from 'date-fns';", "import { format } from 'date-fns';\nimport { fr } from 'date-fns/locale';"];

module.exports = {
    [D + 'AccountApiContainer.tsx']: [
        DATE_IMPORT,
        ["title={'Account API'}", "title={'Clés API'}"],
        ["title={'Create API Key'}", "title={'Créer une clé API'}"],
        ["title={'API Keys'}", "title={'Clés API'}"],
        ["title={'Delete API Key'}", "title={'Supprimer la clé API'}"],
        ["confirm={'Delete Key'}", "confirm={'Supprimer la clé'}"],
        [
            'All requests using the <Code>{deleteIdentifier}</Code> key will be invalidated.',
            'Toutes les requêtes utilisant la clé <Code>{deleteIdentifier}</Code> seront refusées.',
        ],
        ["loading ? 'Loading...' : 'No API keys exist for this account.'", "loading ? 'Chargement…' : 'Aucune clé API pour ce compte.'"],
        ['                                        Last used:&nbsp;\n', '                                        Dernière utilisation :&nbsp;\n'],
        [
            "key.lastUsedAt ? format(key.lastUsedAt, 'MMM do, yyyy HH:mm') : 'Never'",
            "key.lastUsedAt\n                                            ? format(key.lastUsedAt, \"d MMM yyyy 'à' HH:mm\", { locale: fr })\n                                            : 'Jamais'",
        ],
    ],
    [D + 'AccountOverviewContainer.tsx']: [
        ["title={'Account Overview'}", "title={'Mon compte'}"],
        ["title={'2-Factor Required'}", "title={'Double authentification requise'}"],
        [
            'Your account must have two-factor authentication enabled in order to continue.',
            'La double authentification doit être activée sur ton compte pour continuer.',
        ],
        ["title={'Update Password'}", "title={'Changer le mot de passe'}"],
        ["title={'Update Email Address'}", "title={'Changer l’adresse e-mail'}"],
        ["title={'Two-Step Verification'}", "title={'Double authentification'}"],
    ],
    [D + 'ApiKeyModal.tsx']: [
        ['>Your API Key</h3>', '>Ta clé API</h3>'],
        [
            '                The API key you have requested is shown below. Please store this in a safe location, it will not be\n                shown again.\n',
            '                Voici la clé API que tu as demandée. Conserve-la en lieu sûr : elle ne sera plus jamais affichée.\n',
        ],
        ['\n                    Close\n', '\n                    Fermer\n'],
    ],
    [D + 'activity/ActivityLogContainer.tsx']: [
        ["title={'Account Activity Log'}", "title={'Activité du compte'}"],
        ['Clear Filters <XCircleIcon', 'Effacer les filtres <XCircleIcon'],
    ],
    [D + 'forms/ConfigureTwoFactorForm.tsx']: [
        ["'Two-step verification is currently enabled on your account.'", "'La double authentification est activée sur ton compte.'"],
        [
            "'You do not currently have two-step verification enabled on your account. Click the button below to begin configuring it.'",
            "'La double authentification n’est pas activée sur ton compte. Clique sur le bouton ci-dessous pour la configurer.'",
        ],
        ['>Disable Two-Step</Button.Danger>', '>Désactiver</Button.Danger>'],
        ['>Enable Two-Step</Button>', '>Activer la double authentification</Button>'],
    ],
    [D + 'forms/CreateApiKeyForm.tsx']: [
        ["description={'A description of this API key.'}", "description={'Une description pour reconnaître cette clé API.'}"],
        ["label={'Allowed IPs'}", "label={'Adresses IP autorisées'}"],
        [
            "'Leave blank to allow any IP address to use this API key, otherwise provide each IP address on a new line.'",
            "'Laisse vide pour autoriser toutes les adresses IP, sinon indique une adresse IP par ligne.'",
        ],
        ['<Button>Create</Button>', '<Button>Créer</Button>'],
    ],
    [D + 'forms/DisableTOTPDialog.tsx']: [
        ["htmlFor={'totp-password'}>\n                Password\n", "htmlFor={'totp-password'}>\n                Mot de passe\n"],
        ['>Cancel</Button.Text>', '>Annuler</Button.Text>'],
        ["content={'You must enter your account password to continue.'}", "content={'Saisis le mot de passe de ton compte pour continuer.'}"],
        ['\n                        Disable\n', '\n                        Désactiver\n'],
        ["title: 'Disable Two-Step Verification'", "title: 'Désactiver la double authentification'"],
        [
            "description: 'Disabling two-step verification will make your account less secure.'",
            "description: 'Désactiver la double authentification rendra ton compte moins sécurisé.'",
        ],
    ],
    [D + 'forms/RecoveryTokensDialog.tsx']: [
        ["title={'Two-Step Authentication Enabled'}", "title={'Double authentification activée'}"],
        [
            "'Store the codes below somewhere safe. If you lose access to your phone you can use these backup codes to sign in.'",
            "'Conserve ces codes en lieu sûr. Si tu perds l’accès à ton téléphone, ils te permettront de te connecter.'",
        ],
        ['\n                These codes will not be shown again.\n', '\n                Ces codes ne seront plus jamais affichés.\n'],
        ['>Done</Button.Text>', '>Terminé</Button.Text>'],
    ],
    [D + 'forms/SetupTOTPDialog.tsx']: [
        [".join(' ') || 'Loading...'", ".join(' ') || 'Chargement…'"],
        [
            '                Scan the QR code above using the two-step authentication app of your choice. Then, enter the 6-digit\n                code generated into the field below.\n',
            '                Scanne le QR code ci-dessus avec l’application d’authentification de ton choix, puis saisis le code à 6\n                chiffres généré dans le champ ci-dessous.\n',
        ],
        ['\n                Account Password\n', '\n                Mot de passe du compte\n'],
        ['>Cancel</Button.Text>', '>Annuler</Button.Text>'],
        ["'Waiting for QR code to load...'", "'Chargement du QR code…'"],
        ["'You must enter the 6-digit code and your password to continue.'", "'Saisis le code à 6 chiffres et ton mot de passe pour continuer.'"],
        ['\n                        Enable\n', '\n                        Activer\n'],
        ["title: 'Enable Two-Step Verification'", "title: 'Activer la double authentification'"],
        [
            "\"Help protect your account from unauthorized access. You'll be prompted for a verification code each time you sign in.\"",
            "'Protège ton compte contre les accès non autorisés : un code de vérification te sera demandé à chaque connexion.'",
        ],
    ],
    [D + 'forms/UpdateEmailAddressForm.tsx']: [
        ["'You must provide your current account password.'", "'Saisis le mot de passe actuel de ton compte.'"],
        ["message: 'Your primary email has been updated.'", "message: 'Ton adresse e-mail principale a été mise à jour.'"],
        ["title: 'Error'", "title: 'Erreur'"],
        ["label={'Email'}", "label={'Adresse e-mail'}"],
        ["label={'Confirm Password'}", "label={'Confirme avec ton mot de passe'}"],
        ['>Update Email</Button>', '>Mettre à jour l’e-mail</Button>'],
    ],
    [D + 'forms/UpdatePasswordForm.tsx']: [
        ["'You must provide your current password.'", "'Saisis ton mot de passe actuel.'"],
        ["'Password confirmation does not match the password you entered.'", "'La confirmation ne correspond pas au mot de passe saisi.'"],
        ["title: 'Error'", "title: 'Erreur'"],
        ["label={'Current Password'}", "label={'Mot de passe actuel'}"],
        ["label={'New Password'}", "label={'Nouveau mot de passe'}"],
        [
            "'Your new password should be at least 8 characters in length and unique to this website.'",
            "'Ton nouveau mot de passe doit contenir au moins 8 caractères et être propre à ce site.'",
        ],
        ["label={'Confirm New Password'}", "label={'Confirmer le nouveau mot de passe'}"],
        ['>Update Password</Button>', '>Mettre à jour le mot de passe</Button>'],
    ],
    [D + 'search/SearchModal.tsx']: [
        ["'Please enter at least three characters to begin searching.'", "'Saisis au moins trois caractères pour lancer la recherche.'"],
        ["label={'Search term'}", "label={'Recherche'}"],
        ["'Enter a server name, uuid, or allocation to begin searching.'", "'Saisis un nom de serveur, un UUID ou une adresse pour lancer la recherche.'"],
    ],
    [D + 'ssh/AccountSSHContainer.tsx']: [
        DATE_IMPORT,
        ["title={'SSH Keys'}", "title={'Clés SSH'}"],
        ["title={'Add SSH Key'}", "title={'Ajouter une clé SSH'}"],
        ["!data ? 'Loading...' : 'No SSH Keys exist for this account.'", "!data ? 'Chargement…' : 'Aucune clé SSH pour ce compte.'"],
        ['                                        Added on:&nbsp;\n', '                                        Ajoutée le&nbsp;\n'],
        ["format(key.createdAt, 'MMM do, yyyy HH:mm')", "format(key.createdAt, \"d MMM yyyy 'à' HH:mm\", { locale: fr })"],
    ],
    [D + 'ssh/CreateSSHKeyForm.tsx']: [
        ["label={'SSH Key Name'}", "label={'Nom de la clé SSH'}"],
        ["label={'Public Key'}", "label={'Clé publique'}"],
        ["description={'Enter your public SSH key.'}", "description={'Colle ta clé SSH publique.'}"],
        ['<Button>Save</Button>', '<Button>Enregistrer</Button>'],
    ],
    [D + 'ssh/DeleteSSHKeyButton.tsx']: [
        ["title={'Delete SSH Key'}", "title={'Supprimer la clé SSH'}"],
        ["confirm={'Delete Key'}", "confirm={'Supprimer la clé'}"],
        [
            'Removing the <Code>{name}</Code> SSH key will invalidate its usage across the Panel.',
            'La suppression de la clé SSH <Code>{name}</Code> la rendra inutilisable sur tout le panel.',
        ],
    ],
};
