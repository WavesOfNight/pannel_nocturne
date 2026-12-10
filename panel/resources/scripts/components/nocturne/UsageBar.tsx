import React from 'react';
import classNames from 'classnames';

interface Props {
    /** Pourcentage d'utilisation (0-100). null = limite illimitée. */
    percent: number | null;
    className?: string;
    /** Couleur de base quand la valeur est sous les seuils d'alerte. */
    tone?: 'primary' | 'accent' | 'sky';
}

const baseTones = {
    primary: 'from-primary-500 to-primary-300',
    accent: 'from-accent-600 to-accent-400',
    sky: 'from-sky-500 to-sky-300',
};

/**
 * Barre de progression lisible : passe à l'orange au-delà de 80 % et au
 * rouge au-delà de 90 %.
 */
export default ({ percent, className, tone = 'primary' }: Props) => {
    const value = percent === null ? 0 : Math.min(100, Math.max(0, percent));
    const color =
        percent === null
            ? 'from-neutral-500 to-neutral-400'
            : value >= 90
            ? 'from-red-600 to-red-400'
            : value >= 80
            ? 'from-yellow-500 to-yellow-300'
            : baseTones[tone];

    return (
        <div
            className={classNames('h-1.5 w-full overflow-hidden rounded-full bg-white/[0.06]', className)}
            role={'progressbar'}
            aria-valuemin={0}
            aria-valuemax={100}
            aria-valuenow={percent === null ? undefined : Math.round(value)}
        >
            <div
                className={classNames('h-full rounded-full bg-gradient-to-r transition-all duration-500 ease-out', color)}
                style={{ width: percent === null ? '100%' : `${Math.max(value, 2)}%`, opacity: percent === null ? 0.25 : 1 }}
            />
        </div>
    );
};
