import React, { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faTimes } from '@fortawesome/free-solid-svg-icons';
import { useStoreState } from 'easy-peasy';
import NavigationBar from '@/components/NavigationBar';
import BrandLogo from '@/components/nocturne/BrandLogo';
import Breadcrumbs, { Crumb } from '@/components/nocturne/Breadcrumbs';
import Avatar from '@/components/Avatar';
import { ApplicationStore } from '@/state';
import { t } from '@/nocturne/strings';

const SidebarUser = () => {
    const user = useStoreState((state: ApplicationStore) => state.user.data);

    if (!user) return null;

    return (
        <div className={'border-t border-white/[0.05] p-3'}>
            <Link
                to={'/account'}
                className={
                    'flex items-center gap-3 rounded-lg p-2 no-underline transition-colors duration-150 hover:bg-white/[0.04]'
                }
            >
                <span className={'h-9 w-9 flex-shrink-0 overflow-hidden rounded-full ring-2 ring-primary-500/40'}>
                    <Avatar.User size={36} />
                </span>
                <span className={'min-w-0'}>
                    <span className={'block truncate text-sm font-medium text-neutral-100'}>{user.username}</span>
                    <span className={'block truncate text-xs text-neutral-400'}>{user.email}</span>
                </span>
            </Link>
        </div>
    );
};

const SidebarPanel = ({ children, onClose }: { children: React.ReactNode; onClose?: () => void }) => (
    <div className={'flex h-full flex-col'}>
        <div className={'flex h-[4.75rem] flex-shrink-0 items-center justify-between gap-2 px-5'}>
            <BrandLogo />
            {onClose && (
                <button type={'button'} onClick={onClose} className={'nc-icon-btn w-10 px-0'} aria-label={t('nav.close')}>
                    <FontAwesomeIcon icon={faTimes} />
                </button>
            )}
        </div>
        <div className={'flex-1 overflow-y-auto px-3 pb-6'}>{children}</div>
        <SidebarUser />
    </div>
);

interface Props {
    /** Contenu de la barre latérale (sections et liens). */
    sidebar: React.ReactNode;
    /** Fil d'Ariane affiché sous la barre du haut. */
    breadcrumbs?: Crumb[];
    children: React.ReactNode;
}

/**
 * Structure principale du thème : barre latérale fixe sur ordinateur,
 * tiroir coulissant sur mobile, barre du haut flottante et fil d'Ariane.
 */
export default ({ sidebar, breadcrumbs, children }: Props) => {
    const location = useLocation();
    const [open, setOpen] = useState(false);

    // Ferme le tiroir mobile à chaque changement de page.
    useEffect(() => {
        setOpen(false);
    }, [location.pathname]);

    // Empêche le défilement de la page derrière le tiroir ouvert.
    useEffect(() => {
        document.body.style.overflow = open ? 'hidden' : '';

        return () => {
            document.body.style.overflow = '';
        };
    }, [open]);

    return (
        <div className={'min-h-screen'}>
            <aside
                className={
                    'fixed inset-y-0 left-0 z-30 hidden w-[17rem] border-r border-white/[0.05] bg-neutral-900/75 backdrop-blur-xl lg:block'
                }
            >
                <SidebarPanel>{sidebar}</SidebarPanel>
            </aside>

            <AnimatePresence>
                {open && (
                    <div className={'fixed inset-0 z-50 lg:hidden'}>
                        <motion.div
                            className={'absolute inset-0 bg-black/60 backdrop-blur-sm'}
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            exit={{ opacity: 0 }}
                            transition={{ duration: 0.2 }}
                            onClick={() => setOpen(false)}
                        />
                        <motion.aside
                            className={
                                'absolute inset-y-0 left-0 w-[85%] max-w-[19rem] border-r border-white/[0.06] bg-neutral-900 shadow-2xl'
                            }
                            initial={{ x: '-100%' }}
                            animate={{ x: 0 }}
                            exit={{ x: '-100%' }}
                            transition={{ type: 'spring', damping: 30, stiffness: 300 }}
                        >
                            <SidebarPanel onClose={() => setOpen(false)}>{sidebar}</SidebarPanel>
                        </motion.aside>
                    </div>
                )}
            </AnimatePresence>

            <div className={'lg:pl-[17rem]'}>
                <NavigationBar onMenuClick={() => setOpen(true)} />
                {breadcrumbs && breadcrumbs.length > 0 && (
                    <div className={'mx-auto w-full max-w-[1400px] px-4 pt-5 sm:px-6 lg:px-8'}>
                        <Breadcrumbs items={breadcrumbs} />
                    </div>
                )}
                {/*
                  Pas de "position: relative" ici : le menu contextuel natif du gestionnaire
                  de fichiers se positionne par rapport à la page entière.
                */}
                <main>{children}</main>
            </div>
        </div>
    );
};
