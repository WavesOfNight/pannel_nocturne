import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import classNames from 'classnames';
import { useStoreState } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import config from '@/nocturne/config';

export const useBrandName = (): string => {
    const name = useStoreState((state: ApplicationStore) => state.settings.data?.name);

    return config.brand.name || name || 'Pterodactyl';
};

/** Vrai quand un logo horizontal (qui contient déjà le nom) est configuré. */
export const hasFullLogo = Boolean(config.brand.logoUrl) && config.brand.logoStyle === 'full';

type Size = 'sm' | 'md' | 'lg';

const fullLogoSize: Record<Size, string> = {
    sm: 'h-8 max-w-[7.5rem]',
    md: 'h-12 max-w-[12rem]',
    lg: 'h-20 sm:h-24 max-w-[16rem]',
};

const markSize: Record<Size, string> = {
    sm: '',
    md: '',
    lg: '!h-14 !w-14 !rounded-2xl text-2xl',
};

const nameSize: Record<Size, string> = {
    sm: 'text-base',
    md: 'text-lg',
    lg: 'text-2xl',
};

/** Monogramme généré à partir du nom (utilisé sans logo, ou si le logo ne se charge pas). */
const Monogram = ({ className }: { className?: string }) => {
    const name = useBrandName();
    const initial = (name.trim()[0] || 'P').toUpperCase();

    return (
        <span
            aria-hidden
            className={classNames(
                'relative flex h-9 w-9 flex-shrink-0 select-none items-center justify-center rounded-xl',
                'bg-gradient-to-br from-primary-400 via-primary-500 to-accent-500 font-header text-lg font-semibold text-white',
                'shadow-[0_6px_20px_-6px_rgba(93,106,240,0.8)]',
                className
            )}
        >
            {initial}
            <span className={'absolute inset-0 rounded-xl ring-1 ring-inset ring-white/20'} />
        </span>
    );
};

/** Pastille carrée : logo de type « icon » ou, à défaut, monogramme. */
const BrandMark = ({ className }: { className?: string }) => {
    const name = useBrandName();
    const [failed, setFailed] = useState(false);

    if (config.brand.logoUrl && config.brand.logoStyle === 'icon' && !failed) {
        return (
            <img
                src={config.brand.logoUrl}
                alt={name}
                onError={() => setFailed(true)}
                className={classNames('h-9 w-9 flex-shrink-0 rounded-lg object-contain', className)}
            />
        );
    }

    return <Monogram className={className} />;
};

interface LockupProps {
    size?: Size;
    /** Pastille au-dessus du nom au lieu d'à côté (page de connexion). */
    vertical?: boolean;
    /** Masque le nom écrit à côté de la pastille (barre du haut sur mobile). */
    hideName?: boolean;
    className?: string;
}

/**
 * Identité visuelle complète : le logo horizontal seul, ou la pastille + le nom.
 * Si l'image du logo est introuvable, on retombe automatiquement sur le monogramme.
 */
export const BrandLockup = ({ size = 'md', vertical, hideName, className }: LockupProps) => {
    const name = useBrandName();
    const [failed, setFailed] = useState(false);

    if (hasFullLogo && !failed) {
        return (
            <img
                src={config.brand.logoUrl}
                alt={name}
                draggable={false}
                onError={() => setFailed(true)}
                className={classNames(
                    'block w-auto flex-shrink-0 select-none object-contain',
                    'drop-shadow-[0_6px_16px_rgba(0,0,0,0.45)]',
                    fullLogoSize[size],
                    className
                )}
            />
        );
    }

    return (
        <span
            className={classNames(
                'flex min-w-0',
                vertical ? 'flex-col items-center gap-4 text-center' : 'items-center gap-3',
                className
            )}
        >
            <BrandMark className={markSize[size]} />
            {!hideName && (
                <span
                    className={classNames(
                        'truncate font-header font-semibold tracking-tight text-white',
                        nameSize[size]
                    )}
                >
                    {name}
                </span>
            )}
        </span>
    );
};

interface Props {
    className?: string;
    compact?: boolean;
}

/** Logo cliquable qui ramène au tableau de bord. */
export default ({ className, compact }: Props) => {
    const name = useBrandName();

    return (
        <Link to={'/'} title={name} className={classNames('group flex min-w-0 items-center no-underline', className)}>
            <BrandLockup
                size={compact ? 'sm' : 'md'}
                hideName={compact}
                className={'transition-transform duration-200 group-hover:scale-[1.03]'}
            />
        </Link>
    );
};

export { BrandMark };
