import React from 'react';
import { Link } from 'react-router-dom';
import classNames from 'classnames';
import { useStoreState } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import config from '@/nocturne/config';

export const useBrandName = (): string => {
    const name = useStoreState((state: ApplicationStore) => state.settings.data?.name);

    return config.brand.name || name || 'Pterodactyl';
};

interface Props {
    className?: string;
    compact?: boolean;
}

/**
 * Logo du panel : image personnalisée (config.brand.logoUrl) ou monogramme
 * généré à partir du nom du panel.
 */
const BrandMark = ({ className }: { className?: string }) => {
    const name = useBrandName();
    const initial = (name.trim()[0] || 'P').toUpperCase();

    if (config.brand.logoUrl) {
        return (
            <img
                src={config.brand.logoUrl}
                alt={name}
                className={classNames('h-9 w-9 flex-shrink-0 rounded-lg object-contain', className)}
            />
        );
    }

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

export default ({ className, compact }: Props) => {
    const name = useBrandName();

    return (
        <Link to={'/'} className={classNames('group flex min-w-0 items-center gap-3 no-underline', className)}>
            <BrandMark className={'transition-transform duration-200 group-hover:scale-105'} />
            {!compact && (
                <span className={'truncate font-header text-lg font-semibold tracking-tight text-white'}>{name}</span>
            )}
        </Link>
    );
};

export { BrandMark };
