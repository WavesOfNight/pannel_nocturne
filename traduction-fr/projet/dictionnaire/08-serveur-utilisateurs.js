// Serveur : sous-utilisateurs et fenêtres d'aide automatiques (EULA, Java, GSL, disque, limites).
const S = 'resources/scripts/components/server/';
const U = S + 'users/';
const FT = S + 'features/';
const CLOSE = ['\n                            Close\n', '\n                            Fermer\n'];
const CANCEL = ['\n                    Cancel\n', '\n                    Annuler\n'];

module.exports = {
    [U + 'AddSubuserButton.tsx']: [['>New User</Button>', '>Nouvel utilisateur</Button>']],
    [U + 'EditSubuserModal.tsx']: [
        [
            "import ModalContext from '@/context/ModalContext';",
            "import ModalContext from '@/context/ModalContext';\nimport { permissionGroupDescription, permissionGroupTitle } from '@/nocturne/permissionsFr';",
        ],
        ["'Email addresses must not exceed 191 characters.'", "'L’adresse e-mail ne doit pas dépasser 191 caractères.'"],
        ["'A valid email address must be provided.'", "'Saisis une adresse e-mail valide.'"],
        [
            "`${canEditUser ? 'Modify' : 'View'} permissions for ${subuser.email}`",
            "`${canEditUser ? 'Modifier' : 'Voir'} les permissions de ${subuser.email}`",
        ],
        [": 'Create new subuser'}", ": 'Nouveau sous-utilisateur'}"],
        ["{subuser ? 'Save' : 'Invite User'}", "{subuser ? 'Enregistrer' : 'Inviter'}"],
        [
            '                            Only permissions which your account is currently assigned may be selected when creating or\n                            modifying other users.\n',
            '                            Tu ne peux attribuer que les permissions dont ton propre compte dispose lorsque tu crées ou\n                            modifies d’autres utilisateurs.\n',
        ],
        ["label={'User Email'}", "label={'Adresse e-mail'}"],
        [
            "'Enter the email address of the user you wish to invite as a subuser for this server.'",
            "'Saisis l’adresse e-mail de la personne à inviter comme sous-utilisateur de ce serveur.'",
        ],
        ['title={key}', 'title={permissionGroupTitle(key)}'],
        [
            '                                <p css={tw`text-sm text-neutral-400 mb-4`}>{permissions[key].description}</p>\n',
            '                                <p css={tw`text-sm text-neutral-400 mb-4`}>\n                                    {permissionGroupDescription(key, permissions[key].description)}\n                                </p>\n',
        ],
    ],
    [U + 'PermissionRow.tsx']: [
        [
            "import Label from '@/components/elements/Label';",
            "import Label from '@/components/elements/Label';\nimport { permissionDescription, permissionKeyLabel } from '@/nocturne/permissionsFr';",
        ],
        ['\n                    {pkey}\n', '\n                    {permissionKeyLabel(pkey)}\n'],
        [
            '                    <p css={tw`text-xs text-neutral-400 mt-1`}>{permissions[key].keys[pkey]}</p>\n',
            '                    <p css={tw`text-xs text-neutral-400 mt-1`}>\n                        {permissionDescription(key, pkey, permissions[key].keys[pkey])}\n                    </p>\n',
        ],
    ],
    [U + 'RemoveSubuserButton.tsx']: [
        ["title={'Delete this subuser?'}", "title={'Retirer ce sous-utilisateur ?'}"],
        ["buttonText={'Yes, remove subuser'}", "buttonText={'Oui, le retirer'}"],
        [
            '                Are you sure you wish to remove this subuser? They will have all access to this server revoked\n                immediately.\n',
            '                Veux-tu vraiment retirer ce sous-utilisateur ? Tous ses accès à ce serveur seront révoqués\n                immédiatement.\n',
        ],
        ["aria-label={'Delete subuser'}", "aria-label={'Retirer le sous-utilisateur'}"],
    ],
    [U + 'UserRow.tsx']: [
        ['md:block`}>2FA Enabled</p>', 'md:block`}>2FA activée</p>'],
        ["aria-label={'Edit subuser'}", "aria-label={'Modifier le sous-utilisateur'}"],
    ],
    [U + 'UsersContainer.tsx']: [
        ["title={'Users'}", "title={'Utilisateurs'}"],
        ['>It looks like you don&apos;t have any subusers.</p>', '>Tu n’as aucun sous-utilisateur.</p>'],
    ],
    [FT + 'GSLTokenModalFeature.tsx']: [
        ['>Invalid GSL token!</h2>', '>Jeton GSL invalide !</h2>'],
        [
            '                        It seems like your Gameserver Login Token (GSL token) is invalid or has expired.\n',
            '                        Ton jeton de connexion de serveur de jeu (GSL token) semble invalide ou expiré.\n',
        ],
        [
            '                        You can either generate a new one and enter it below or leave the field blank to remove it\n                        completely.\n',
            '                        Tu peux en générer un nouveau et le saisir ci-dessous, ou laisser le champ vide pour le\n                        supprimer complètement.\n',
        ],
        ["label={'GSL Token'}", "label={'Jeton GSL'}"],
        [
            "description={'Visit https://steamcommunity.com/dev/managegameservers to generate a token.'}",
            "description={\n                                'Rends-toi sur https://steamcommunity.com/dev/managegameservers pour générer un jeton.'\n                            }",
        ],
        ['\n                            Update GSL Token\n', '\n                            Mettre à jour le jeton GSL\n'],
    ],
    [FT + 'HytaleOauthRequireFeature.tsx']: [
        ['>Authentication Required</h2>', '>Authentification requise</h2>'],
        [
            '                You need to authenticate with your Hytale account to download or update server files. Please log in to\n                continue.\n',
            '                Tu dois t’authentifier avec ton compte Hytale pour télécharger ou mettre à jour les fichiers du serveur.\n                Connecte-toi pour continuer.\n',
        ],
        CANCEL,
        ['\n                    Log in\n', '\n                    Se connecter\n'],
    ],
    [FT + 'JavaVersionModalFeature.tsx']: [
        ['>Unsupported Java Version</h2>', '>Version de Java non prise en charge</h2>'],
        [
            'This server is currently running an unsupported version of Java and cannot be started.',
            'Ce serveur utilise une version de Java non prise en charge et ne peut pas démarrer.',
        ],
        [
            '&nbsp;Please select a supported version from the list below to continue starting the server.',
            '&nbsp;Choisis une version prise en charge dans la liste ci-dessous pour démarrer le serveur.',
        ],
        CANCEL,
        ['\n                        Update Docker Image\n', '\n                        Changer l’image Docker\n'],
    ],
    [FT + 'PIDLimitModalFeature.tsx']: [
        ['>Memory or process limit reached...</h2>', '>Limite de mémoire ou de processus atteinte…</h2>'],
        [
            '>This server has reached the maximum process or memory limit.</p>',
            '>Ce serveur a atteint sa limite de processus ou de mémoire.</p>',
        ],
        [
            '                        Increasing <code css={tw`font-mono bg-neutral-900`}>container_pid_limit</code> in the wings\n                        configuration, <code css={tw`font-mono bg-neutral-900`}>config.yml</code>, might help resolve\n                        this issue.\n',
            '                        Augmenter <code css={tw`font-mono bg-neutral-900`}>container_pid_limit</code> dans la\n                        configuration de Wings (<code css={tw`font-mono bg-neutral-900`}>config.yml</code>) peut aider à\n                        résoudre ce problème.\n',
        ],
        [
            '                        <b>Note: Wings must be restarted for the configuration file changes to take effect</b>\n',
            '                        <b>\n                            Remarque : Wings doit être redémarré pour que les changements de configuration soient pris\n                            en compte.\n                        </b>\n',
        ],
        CLOSE,
        ['>Possible resource limit reached...</h2>', '>Limite de ressources probablement atteinte…</h2>'],
        [
            '                        This server is attempting to use more resources than allocated. Please contact the administrator\n                        and give them the error below.\n',
            '                        Ce serveur tente d’utiliser plus de ressources que celles qui lui sont allouées. Contacte un\n                        administrateur et transmets-lui l’erreur ci-dessous.\n',
        ],
    ],
    [FT + 'SteamDiskSpaceFeature.tsx']: [
        ['>Out of available disk space...</h2>', '>Espace disque insuffisant…</h2>'],
        [
            '                        This server has run out of available disk space and cannot complete the install or update\n                        process.\n                    </p>',
            '                        Ce serveur n’a plus d’espace disque disponible et ne peut pas terminer l’installation ou la mise\n                        à jour.\n                    </p>',
        ],
        [
            "                        Ensure the machine has enough disk space by typing{' '}\n                        <code css={tw`font-mono bg-neutral-900 rounded py-1 px-2`}>df -h</code> on the machine hosting\n                        this server. Delete files or increase the available disk space to resolve the issue.\n",
            "                        Vérifie que la machine dispose d’assez d’espace disque en tapant{' '}\n                        <code css={tw`font-mono bg-neutral-900 rounded py-1 px-2`}>df -h</code> sur la machine qui\n                        héberge ce serveur. Supprime des fichiers ou augmente l’espace disque disponible pour régler le\n                        problème.\n",
        ],
        [
            '                        This server has run out of available disk space and cannot complete the install or update\n                        process. Please get in touch with the administrator(s) and inform them of disk space issues.\n',
            '                        Ce serveur n’a plus d’espace disque disponible et ne peut pas terminer l’installation ou la mise\n                        à jour. Contacte un administrateur pour lui signaler le manque d’espace disque.\n',
        ],
        CLOSE,
    ],
    [FT + 'eula/EulaModalFeature.tsx']: [
        ['>Accept Minecraft&reg; EULA</h2>', '>Accepter l’EULA de Minecraft&reg;</h2>'],
        [
            "                By pressing {'\"I Accept\"'} below you are indicating your agreement to the&nbsp;\n",
            '                En cliquant sur « J’accepte » ci-dessous, tu acceptes le contrat de licence (EULA) de&nbsp;\n',
        ],
        ['\n                    Minecraft&reg; EULA\n', '\n                    Minecraft&reg;\n'],
        CANCEL,
        ['\n                    I Accept\n', '\n                    J’accepte\n'],
    ],
};
