import React from 'react';
import classNames from 'classnames';
import { t } from '@/nocturne/strings';

export type NocturneStatus =
    | 'running'
    | 'starting'
    | 'stopping'
    | 'offline'
    | 'suspended'
    | 'installing'
    | 'install_failed'
    | 'reinstall_failed'
    | 'restoring_backup'
    | 'transferring'
    | 'maintenance'
    | 'error'
    | 'unknown';

type Tone = 'green' | 'amber' | 'red' | 'indigo' | 'gray';

const tones: Record<Tone, { badge: string; dot: string }> = {
    green: { badge: 'bg-green-500/10 text-green-300 ring-green-500/25', dot: 'bg-green-400 text-green-400' },
    amber: { badge: 'bg-yellow-500/10 text-yellow-200 ring-yellow-500/25', dot: 'bg-yellow-400 text-yellow-400' },
    red: { badge: 'bg-red-500/10 text-red-300 ring-red-500/25', dot: 'bg-red-400 text-red-400' },
    indigo: { badge: 'bg-primary-500/10 text-primary-200 ring-primary-500/25', dot: 'bg-primary-400 text-primary-400' },
    gray: { badge: 'bg-white/5 text-neutral-300 ring-white/10', dot: 'bg-neutral-400 text-neutral-400' },
};

const toneFor = (status: NocturneStatus): Tone => {
    switch (status) {
        case 'running':
            return 'green';
        case 'starting':
        case 'stopping':
        case 'maintenance':
            return 'amber';
        case 'offline':
        case 'suspended':
        case 'install_failed':
        case 'reinstall_failed':
        case 'error':
            return 'red';
        case 'installing':
        case 'restoring_backup':
        case 'transferring':
            return 'indigo';
        default:
            return 'gray';
    }
};

export const statusDotClass = (status: NocturneStatus): string => tones[toneFor(status)].dot;

interface Props {
    status: NocturneStatus;
    className?: string;
    /** Affiche uniquement la pastille, sans libellé. */
    dotOnly?: boolean;
}

export default ({ status, className, dotOnly }: Props) => {
    const tone = tones[toneFor(status)];
    const animated = status === 'running' || status === 'starting' || status === 'stopping';

    if (dotOnly) {
        return (
            <span
                title={t(`status.${status}`)}
                className={classNames('nc-dot', tone.dot, { 'nc-pulse': animated }, className)}
            />
        );
    }

    return (
        <span className={classNames('nc-badge', tone.badge, className)}>
            <span className={classNames('nc-dot', tone.dot, { 'nc-pulse': animated })} />
            {t(`status.${status}`)}
        </span>
    );
};
