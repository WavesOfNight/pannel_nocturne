import React from 'react';
import Icon from '@/components/elements/Icon';
import { IconDefinition } from '@fortawesome/free-solid-svg-icons';
import classNames from 'classnames';
import styles from './style.module.css';
import CopyOnClick from '@/components/elements/CopyOnClick';
import UsageBar from '@/components/nocturne/UsageBar';

interface StatBlockProps {
    title: string;
    copyOnClick?: string;
    /** Classe de couleur d'alerte (bg-yellow-500 / bg-red-500) fournie par ServerDetailsBlock. */
    color?: string | undefined;
    icon: IconDefinition;
    children: React.ReactNode;
    className?: string;
    /** Pourcentage d'utilisation : affiche une barre de progression sous la valeur. */
    percent?: number | null;
    tone?: 'primary' | 'accent' | 'sky';
}

export default ({ title, copyOnClick, icon, color, className, children, percent, tone }: StatBlockProps) => {
    const alarm = color === 'bg-red-500' ? 'red' : color === 'bg-yellow-500' ? 'yellow' : null;

    return (
        <CopyOnClick text={copyOnClick}>
            <div className={classNames(styles.stat_block, 'nc-card', className)}>
                <div
                    className={classNames(styles.status_bar, {
                        'bg-red-500': alarm === 'red',
                        'bg-yellow-500': alarm === 'yellow',
                        'bg-primary-500/40': !alarm,
                    })}
                />
                <div
                    className={classNames(styles.icon, {
                        'bg-red-500/15 text-red-300': alarm === 'red',
                        'bg-yellow-500/15 text-yellow-300': alarm === 'yellow',
                        'bg-primary-500/15 text-primary-300': !alarm,
                    })}
                >
                    <Icon icon={icon} />
                </div>
                <div className={'flex w-full min-w-0 flex-col justify-center overflow-hidden'}>
                    <p className={'nc-eyebrow truncate leading-tight'}>{title}</p>
                    <div className={'mt-0.5 w-full truncate text-base font-semibold leading-7 text-neutral-50'}>
                        {children}
                    </div>
                    {percent !== undefined && <UsageBar percent={percent} tone={tone} className={'mt-1.5'} />}
                </div>
            </div>
        </CopyOnClick>
    );
};
