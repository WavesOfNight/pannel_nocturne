import React from 'react';
import { Link } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faChevronRight, faHome } from '@fortawesome/free-solid-svg-icons';
import { t } from '@/nocturne/strings';

export interface Crumb {
    label: string;
    to?: string;
}

export default ({ items }: { items: Crumb[] }) => (
    <nav aria-label={'Fil d’Ariane'} className={'flex min-w-0 items-center text-sm'}>
        <ol className={'flex min-w-0 items-center gap-2'}>
            <li className={'flex-shrink-0'}>
                <Link
                    to={'/'}
                    className={'flex items-center text-neutral-400 no-underline hover:text-primary-300'}
                    aria-label={t('nav.home')}
                >
                    <FontAwesomeIcon icon={faHome} className={'h-3.5 w-3.5'} />
                </Link>
            </li>
            {items.map((item, index) => {
                const last = index === items.length - 1;

                return (
                    <li key={`${item.label}_${index}`} className={'flex min-w-0 items-center gap-2'}>
                        <FontAwesomeIcon
                            icon={faChevronRight}
                            className={'h-2.5 w-2.5 flex-shrink-0 text-neutral-500'}
                        />
                        {item.to && !last ? (
                            <Link
                                to={item.to}
                                className={'truncate text-neutral-400 no-underline hover:text-primary-300'}
                            >
                                {item.label}
                            </Link>
                        ) : (
                            <span
                                className={last ? 'truncate font-medium text-neutral-100' : 'truncate text-neutral-400'}
                                aria-current={last ? 'page' : undefined}
                            >
                                {item.label}
                            </span>
                        )}
                    </li>
                );
            })}
        </ol>
    </nav>
);
