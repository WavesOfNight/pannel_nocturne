// Serveur : gestionnaire de fichiers, éditeur, envois, actions groupées.
const F = 'resources/scripts/components/server/files/';
const CODE = '<code css={tw`font-mono bg-black rounded py-px px-1`}>';

module.exports = {
    [F + 'ChmodFileModal.tsx']: [
        ["label={'File Mode'}", "label={'Permissions (mode)'}"],
        ['<Button css={tw`w-full`}>Update</Button>', '<Button css={tw`w-full`}>Mettre à jour</Button>'],
    ],
    [F + 'FileDropdownMenu.tsx']: [
        ["title={`Delete ${file.isFile ? 'File' : 'Directory'}`}", "title={`Supprimer ${file.isFile ? 'le fichier' : 'le dossier'}`}"],
        ["confirm={'Delete'}", "confirm={'Supprimer'}"],
        [
            "                You will not be able to recover the contents of&nbsp;\n                <span className={'font-semibold text-gray-50'}>{file.name}</span> once deleted.\n",
            "                Une fois supprimé, le contenu de&nbsp;\n                <span className={'font-semibold text-gray-50'}>{file.name}</span> ne pourra pas être récupéré.\n",
        ],
        ["title={'Rename'}", "title={'Renommer'}"],
        ["title={'Move'}", "title={'Déplacer'}"],
        ["title={'Copy'}", "title={'Dupliquer'}"],
        ["title={'Unarchive'}", "title={'Décompresser'}"],
        ["title={'Archive'}", "title={'Compresser'}"],
        ["title={'Download'}", "title={'Télécharger'}"],
        ["title={'Delete'}", "title={'Supprimer'}"],
    ],
    [F + 'FileEditContainer.tsx']: [
        [
            [
                "                        You&apos;re editing a " + CODE + ".pteroignore</code>{' '}",
                '                        file. Any files or directories listed in here will be excluded from backups. Wildcards are',
                '                        supported by using an asterisk (' + CODE + '*</code>).',
                '                        You can negate a prior rule by prepending an exclamation point (',
                '                        ' + CODE + '!</code>).',
                '',
            ].join('\n'),
            [
                '                        Tu modifies un fichier ' + CODE + '.pteroignore</code>',
                '                        : les fichiers et dossiers listés ici seront exclus des sauvegardes. Les jokers sont acceptés',
                '                        avec un astérisque (' + CODE + '*</code>). Tu peux',
                '                        inverser une règle précédente en la préfixant par un point d’exclamation (',
                '                        ' + CODE + '!</code>).',
                '',
            ].join('\n'),
        ],
        ['\n                            Save Content\n', '\n                            Enregistrer\n'],
        ['\n                            Create File\n', '\n                            Créer le fichier\n'],
    ],
    [F + 'FileManagerContainer.tsx']: [
        ["title={'File Manager'}", "title={'Gestionnaire de fichiers'}"],
        ['<Button>New File</Button>', '<Button>Nouveau fichier</Button>'],
        ['>This directory seems to be empty.</p>', '>Ce dossier est vide.</p>'],
        [
            '                                            This directory is too large to display in the browser, limiting the output\n                                            to the first 250 files.\n',
            '                                            Ce dossier est trop volumineux pour être affiché dans le navigateur : seuls\n                                            les 250 premiers fichiers sont listés.\n',
        ],
    ],
    [F + 'FileManagerStatus.tsx']: [
        ['\n                    Cancel Uploads\n', '\n                    Annuler les envois\n'],
        ['>Close</Button.Text>', '>Fermer</Button.Text>'],
        ["title: 'File Uploads'", "title: 'Envois de fichiers'"],
        ["description: 'The following files are being uploaded to your server.'", "description: 'Les fichiers suivants sont en cours d’envoi vers ton serveur.'"],
        ['`${count} files are uploading, click to view`', '`${count} fichier(s) en cours d’envoi, clique pour voir`'],
    ],
    [F + 'FileNameModal.tsx']: [
        ["label={'File Name'}", "label={'Nom du fichier'}"],
        ["description={'Enter the name that this file should be saved as.'}", "description={'Saisis le nom sous lequel enregistrer ce fichier.'}"],
        ['>Create File</Button>', '>Créer le fichier</Button>'],
    ],
    [F + 'FileObjectRow.tsx']: [
        [
            "import { differenceInHours, format, formatDistanceToNow } from 'date-fns';",
            "import { differenceInHours, format, formatDistanceToNow } from 'date-fns';\nimport { fr } from 'date-fns/locale';",
        ],
        ["format(file.modifiedAt, 'MMM do, yyyy h:mma')", "format(file.modifiedAt, \"d MMM yyyy 'à' HH:mm\", { locale: fr })"],
        ['formatDistanceToNow(file.modifiedAt, { addSuffix: true })', 'formatDistanceToNow(file.modifiedAt, { addSuffix: true, locale: fr })'],
    ],
    [F + 'MassActionsBar.tsx']: [
        ["setLoadingMessage('Archiving files...')", "setLoadingMessage('Compression des fichiers…')"],
        ["setLoadingMessage('Deleting files...')", "setLoadingMessage('Suppression des fichiers…')"],
        ["title={'Delete Files'}", "title={'Supprimer les fichiers'}"],
        ["confirm={'Delete'}", "confirm={'Supprimer'}"],
        [
            "                        Are you sure you want to delete&nbsp;\n                        <span className={'font-semibold text-gray-50'}>{selectedFiles.length} files</span>? This is a\n                        permanent action and the files cannot be recovered.\n",
            "                        Veux-tu vraiment supprimer&nbsp;\n                        <span className={'font-semibold text-gray-50'}>{selectedFiles.length} fichier(s)</span> ? Cette\n                        action est définitive et les fichiers ne pourront pas être récupérés.\n",
        ],
        ['<li>and {selectedFiles.length - 15} others</li>', '<li>et {selectedFiles.length - 15} autre(s)</li>'],
        ['<Button onClick={() => setShowMove(true)}>Move</Button>', '<Button onClick={() => setShowMove(true)}>Déplacer</Button>'],
        ['<Button onClick={onClickCompress}>Archive</Button>', '<Button onClick={onClickCompress}>Compresser</Button>'],
        ['\n                                    Delete\n', '\n                                    Supprimer\n'],
    ],
    [F + 'NewDirectoryButton.tsx']: [
        ["'A valid directory name must be provided.'", "'Saisis un nom de dossier valide.'"],
        ["title: 'Create Directory'", "title: 'Créer un dossier'"],
        ["label={'Name'}", "label={'Nom'}"],
        ['>This directory will be created as&nbsp;</span>', '>Ce dossier sera créé ici :&nbsp;</span>'],
        ['\n                            Cancel\n', '\n                            Annuler\n'],
        ['\n                            Create\n', '\n                            Créer\n'],
        ['\n                Create Directory\n', '\n                Nouveau dossier\n'],
    ],
    [F + 'RenameFileModal.tsx']: [
        ["label={'File Name'}", "label={'Nom du fichier'}"],
        [
            "'Enter the new name and directory of this file or folder, relative to the current directory.'",
            "'Saisis le nouveau nom et l’emplacement de ce fichier ou dossier, par rapport au dossier actuel.'",
        ],
        ["useMoveTerminology ? 'Move' : 'Rename'", "useMoveTerminology ? 'Déplacer' : 'Renommer'"],
        ['>New location:</strong>', '>Nouvel emplacement :</strong>'],
    ],
    [F + 'UploadButton.tsx']: [
        ["addError('Folder uploads are not supported.', 'Error')", "addError('L’envoi de dossiers n’est pas pris en charge.', 'Erreur')"],
        ['\n                                    Drag and drop files to upload.\n', '\n                                    Glisse-dépose des fichiers ici pour les envoyer.\n'],
        ['\n                Upload\n', '\n                Envoyer\n'],
    ],
};
