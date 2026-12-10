import * as React from 'react';
import { useState } from 'react';
import { NavLink } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import {
    faBars,
    faExternalLinkAlt,
    faServer,
    faShoppingCart,
    faSignOutAlt,
    faTools,
} from '@fortawesome/free-solid-svg-icons';
import { useStoreState } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import SearchContainer from '@/components/dashboard/search/SearchContainer';
import http from '@/api/http';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';
import Tooltip from '@/components/elements/tooltip/Tooltip';
import Avatar from '@/components/Avatar';
import BrandLogo from '@/components/nocturne/BrandLogo';
import config from '@/nocturne/config';
import { t } from '@/nocturne/strings';
import useBoutique from '@/nocturne/useBoutique';

interface Props {
    /** Ouvre le tiroir de navigation mobile (fourni par AppLayout). */
    onMenuClick?: () => void;
}

/**
 * Barre du haut flottante : recherche, liens rapides, profil et déconnexion.
 */
export default ({ onMenuClick }: Props) => {
    const rootAdmin = useStoreState((state: ApplicationStore) => state.user.data!.rootAdmin);
    const username = useStoreState((state: ApplicationStore) => state.user.data!.username);
    const [isLoggingOut, setIsLoggingOut] = useState(false);
    const boutique = useBoutique();

    const onTriggerLogout = () => {
        setIsLoggingOut(true);
        http.post('/auth/logout').finally(() => {
            // @ts-expect-error this is valid
            window.location = '/';
        });
    };

    return (
        <header
            className={
                'sticky top-0 z-20 bg-gradient-to-b from-[#0e1028] via-[#0e1028]/80 to-transparent px-3 pb-2 pt-3 sm:px-6 sm:pt-4 lg:px-8'
            }
        >
            <SpinnerOverlay visible={isLoggingOut} fixed />
            <div className={'mx-auto w-full max-w-[1400px]'}>
                <div
                    className={
                        'flex h-16 items-center gap-1 rounded-xl border border-white/[0.05] bg-[#151838]/80 px-2 shadow-card backdrop-blur-xl sm:gap-2 sm:px-3'
                    }
                >
                    {onMenuClick && (
                        <button
                            type={'button'}
                            onClick={onMenuClick}
                            className={'nc-icon-btn w-10 flex-shrink-0 px-0 lg:hidden'}
                            aria-label={t('nav.menu')}
                        >
                            <FontAwesomeIcon icon={faBars} />
                        </button>
                    )}
                    <BrandLogo compact className={'mr-1 flex-shrink-0 lg:hidden'} />
                    <SearchContainer />
                    <div className={'ml-auto flex flex-shrink-0 items-center gap-0.5 sm:gap-1'}>
                        {config.website.url && (
                            <a
                                href={config.website.url}
                                target={'_blank'}
                                rel={'noopener noreferrer'}
                                className={'nc-icon-btn hidden md:inline-flex'}
                            >
                                <FontAwesomeIcon icon={faExternalLinkAlt} />
                                <span className={'hidden xl:inline'}>{config.website.label}</span>
                            </a>
                        )}
                        <NavLink
                            to={'/'}
                            exact
                            className={'nc-icon-btn hidden md:inline-flex'}
                            activeClassName={'active'}
                        >
                            <FontAwesomeIcon icon={faServer} />
                            <span className={'hidden xl:inline'}>{t('nav.dashboard')}</span>
                        </NavLink>
                        {boutique?.boutique && (
                            <a href={'/boutique'} className={'nc-icon-btn hidden md:inline-flex'}>
                                <FontAwesomeIcon icon={faShoppingCart} />
                                <span className={'hidden xl:inline'}>{t('nav.shop')}</span>
                            </a>
                        )}
                        {rootAdmin && (
                            <a href={'/admin'} rel={'noreferrer'} className={'nc-icon-btn'}>
                                <FontAwesomeIcon icon={faTools} />
                                <span className={'hidden xl:inline'}>{t('nav.admin')}</span>
                            </a>
                        )}
                        <NavLink to={'/account'} className={'nc-icon-btn pl-1.5'} activeClassName={'active'}>
                            <span
                                className={
                                    'flex h-7 w-7 flex-shrink-0 items-center overflow-hidden rounded-full ring-2 ring-primary-500/40'
                                }
                            >
                                <Avatar.User size={28} />
                            </span>
                            <span className={'hidden max-w-[9rem] truncate sm:inline'}>{username}</span>
                        </NavLink>
                        <Tooltip placement={'bottom'} content={t('nav.logout')}>
                            <button
                                type={'button'}
                                onClick={onTriggerLogout}
                                className={'nc-icon-btn w-10 px-0 hover:!bg-red-500/10 hover:!text-red-300'}
                                aria-label={t('nav.logout')}
                            >
                                <FontAwesomeIcon icon={faSignOutAlt} />
                            </button>
                        </Tooltip>
                    </div>
                </div>
            </div>
        </header>
    );
};
