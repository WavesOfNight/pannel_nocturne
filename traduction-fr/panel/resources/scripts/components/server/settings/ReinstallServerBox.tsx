import React, { useEffect, useState } from 'react';
import { ServerContext } from '@/state/server';
import TitledGreyBox from '@/components/elements/TitledGreyBox';
import reinstallServer from '@/api/server/reinstallServer';
import { Actions, useStoreActions } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import { httpErrorToHuman } from '@/api/http';
import tw from 'twin.macro';
import { Button } from '@/components/elements/button/index';
import { Dialog } from '@/components/elements/dialog';

export default () => {
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const skipScripts = ServerContext.useStoreState((state) => state.server.data!.skipScripts);
    const [modalVisible, setModalVisible] = useState(false);
    const { addFlash, clearFlashes } = useStoreActions((actions: Actions<ApplicationStore>) => actions.flashes);

    const reinstall = () => {
        clearFlashes('settings');
        reinstallServer(uuid)
            .then(() => {
                addFlash({
                    key: 'settings',
                    type: 'success',
                    message: 'La réinstallation de ton serveur a commencé.',
                });
            })
            .catch((error) => {
                console.error(error);

                addFlash({ key: 'settings', type: 'error', message: httpErrorToHuman(error) });
            })
            .then(() => setModalVisible(false));
    };

    useEffect(() => {
        clearFlashes();
    }, []);

    if (skipScripts) {
        return (
            <TitledGreyBox title={'Réinstaller le serveur'}>
                <p css={tw`text-sm`}>
                    La réinstallation est désactivée car ce serveur est configuré pour ignorer le script d’installation
                    de son egg. Pour réinstaller ce serveur, contacte un administrateur.
                </p>
            </TitledGreyBox>
        );
    }

    return (
        <TitledGreyBox title={'Réinstaller le serveur'} css={tw`relative`}>
            <Dialog.Confirm
                open={modalVisible}
                title={'Confirmer la réinstallation'}
                confirm={'Oui, réinstaller'}
                onClose={() => setModalVisible(false)}
                onConfirmed={reinstall}
            >
                Ton serveur va être arrêté et certains fichiers pourraient être supprimés ou modifiés pendant
                l’opération. Veux-tu vraiment continuer ?
            </Dialog.Confirm>
            <p css={tw`text-sm`}>
                La réinstallation arrête ton serveur puis relance le script d’installation qui l’a configuré à
                l’origine.&nbsp;
                <strong css={tw`font-medium`}>
                    Certains fichiers pourraient être supprimés ou modifiés pendant l’opération : sauvegarde tes données
                    avant de continuer.
                </strong>
            </p>
            <div css={tw`mt-6 text-right`}>
                <Button.Danger variant={Button.Variants.Secondary} onClick={() => setModalVisible(true)}>
                    Réinstaller le serveur
                </Button.Danger>
            </div>
        </TitledGreyBox>
    );
};
