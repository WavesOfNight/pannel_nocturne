import React, { useEffect, useState } from 'react';
import classNames from 'classnames';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faPlay, faRedoAlt, faSkull, faStop } from '@fortawesome/free-solid-svg-icons';
import Can from '@/components/elements/Can';
import { ServerContext } from '@/state/server';
import { PowerAction } from '@/components/server/console/ServerConsoleContainer';
import { Dialog } from '@/components/elements/dialog';
import { t } from '@/nocturne/strings';

interface PowerButtonProps {
    className?: string;
}

const base =
    'inline-flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-all duration-150 lg:flex-none disabled:cursor-not-allowed disabled:opacity-40 disabled:shadow-none';

const variants = {
    start: 'bg-green-500 text-white hover:bg-green-400 shadow-[0_6px_18px_-6px_rgba(16,185,129,0.7)]',
    restart: 'bg-white/[0.06] text-neutral-100 ring-1 ring-inset ring-white/10 hover:bg-white/[0.1]',
    stop: 'bg-red-500 text-white hover:bg-red-400 shadow-[0_6px_18px_-6px_rgba(244,63,94,0.7)]',
};

export default ({ className }: PowerButtonProps) => {
    const [open, setOpen] = useState(false);
    const status = ServerContext.useStoreState((state) => state.status.value);
    const instance = ServerContext.useStoreState((state) => state.socket.instance);

    const killable = status === 'stopping';
    const onButtonClick = (
        action: PowerAction | 'kill-confirmed',
        e: React.MouseEvent<HTMLButtonElement, MouseEvent>
    ): void => {
        e.preventDefault();
        if (action === 'kill') {
            return setOpen(true);
        }

        if (instance) {
            setOpen(false);
            instance.send('set state', action === 'kill-confirmed' ? 'kill' : action);
        }
    };

    useEffect(() => {
        if (status === 'offline') {
            setOpen(false);
        }
    }, [status]);

    return (
        <div className={className}>
            <Dialog.Confirm
                open={open}
                hideCloseIcon
                onClose={() => setOpen(false)}
                title={'Forcer l’arrêt du processus'}
                confirm={'Continuer'}
                onConfirmed={onButtonClick.bind(this, 'kill-confirmed')}
            >
                Forcer l’arrêt d’un serveur peut corrompre ses données.
            </Dialog.Confirm>
            <Can action={'control.start'}>
                <button
                    type={'button'}
                    className={classNames(base, variants.start)}
                    disabled={status !== 'offline'}
                    onClick={onButtonClick.bind(this, 'start')}
                >
                    <FontAwesomeIcon icon={faPlay} className={'h-3 w-3'} />
                    {t('console.power.start')}
                </button>
            </Can>
            <Can action={'control.restart'}>
                <button
                    type={'button'}
                    className={classNames(base, variants.restart)}
                    disabled={!status}
                    onClick={onButtonClick.bind(this, 'restart')}
                >
                    <FontAwesomeIcon icon={faRedoAlt} className={'h-3 w-3'} />
                    {t('console.power.restart')}
                </button>
            </Can>
            <Can action={'control.stop'}>
                <button
                    type={'button'}
                    className={classNames(base, variants.stop)}
                    disabled={status === 'offline'}
                    onClick={onButtonClick.bind(this, killable ? 'kill' : 'stop')}
                >
                    <FontAwesomeIcon icon={killable ? faSkull : faStop} className={'h-3 w-3'} />
                    {killable ? t('console.power.kill') : t('console.power.stop')}
                </button>
            </Can>
        </div>
    );
};
