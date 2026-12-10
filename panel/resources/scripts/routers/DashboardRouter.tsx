import React from 'react';
import { Route, Switch } from 'react-router-dom';
import { useStoreState } from 'easy-peasy';
import { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import {
    faCode,
    faFingerprint,
    faHistory,
    faPuzzlePiece,
    faReceipt,
    faServer,
    faShoppingCart,
    faTools,
    faUserShield,
} from '@fortawesome/free-solid-svg-icons';
import DashboardContainer from '@/components/dashboard/DashboardContainer';
import { NotFound } from '@/components/elements/ScreenBlock';
import TransitionRouter from '@/TransitionRouter';
import { useLocation } from 'react-router';
import Spinner from '@/components/elements/Spinner';
import routes from '@/routers/routes';
import AppLayout from '@/components/nocturne/AppLayout';
import { SidebarLink, SidebarSection } from '@/components/nocturne/Sidebar';
import SidebarServers from '@/components/nocturne/SidebarServers';
import { Crumb } from '@/components/nocturne/Breadcrumbs';
import { t } from '@/nocturne/strings';
import useBoutique from '@/nocturne/useBoutique';

const accountIcons: Record<string, IconDefinition> = {
    '/': faUserShield,
    '/api': faCode,
    '/ssh': faFingerprint,
    '/activity': faHistory,
};

const accountPath = (path: string) => `/account/${path}`.replace('//', '/');

export default () => {
    const location = useLocation();
    const rootAdmin = useStoreState((state) => state.user.data!.rootAdmin);
    const boutique = useBoutique();

    const breadcrumbs: Crumb[] = [];
    if (location.pathname.startsWith('/account')) {
        const sub = location.pathname.replace(/^\/account/, '').replace(/\/+$/, '') || '/';
        const route = routes.account.find((r) => r.path === sub);

        breadcrumbs.push({ label: t('nav.account'), to: '/account' });
        if (route && route.path !== '/') {
            breadcrumbs.push({ label: t(`account.${route.path}`, route.name) });
        } else {
            breadcrumbs.push({ label: t('account./') });
        }
    } else {
        breadcrumbs.push({ label: t('nav.dashboard') });
    }

    const sidebar = (
        <>
            <SidebarSection title={t('section.navigation')}>
                <SidebarLink to={'/'} exact icon={faServer}>
                    {t('nav.dashboard')}
                </SidebarLink>
                {boutique?.boutique && (
                    <SidebarLink href={'/boutique'} icon={faShoppingCart}>
                        {t('nav.shop')}
                    </SidebarLink>
                )}
                {boutique && (
                    <SidebarLink href={'/boutique/abonnements'} icon={faReceipt}>
                        {t('nav.subscriptions')}
                    </SidebarLink>
                )}
                {rootAdmin && (
                    <SidebarLink href={'/admin'} icon={faTools}>
                        {t('nav.admin')}
                    </SidebarLink>
                )}
            </SidebarSection>
            <SidebarSection title={t('section.account')}>
                {routes.account
                    .filter((route) => !!route.name)
                    .map(({ path, name, exact = false }) => (
                        <SidebarLink
                            key={path}
                            to={accountPath(path)}
                            exact={exact}
                            icon={accountIcons[path] || faPuzzlePiece}
                        >
                            {t(`account.${path}`, name)}
                        </SidebarLink>
                    ))}
            </SidebarSection>
            <SidebarServers />
        </>
    );

    return (
        <AppLayout sidebar={sidebar} breadcrumbs={breadcrumbs}>
            <TransitionRouter>
                <React.Suspense fallback={<Spinner centered />}>
                    <Switch location={location}>
                        <Route path={'/'} exact>
                            <DashboardContainer />
                        </Route>
                        {routes.account.map(({ path, component: Component }) => (
                            <Route key={path} path={accountPath(path)} exact>
                                <Component />
                            </Route>
                        ))}
                        <Route path={'*'}>
                            <NotFound />
                        </Route>
                    </Switch>
                </React.Suspense>
            </TransitionRouter>
        </AppLayout>
    );
};
