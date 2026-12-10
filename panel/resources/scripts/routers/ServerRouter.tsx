import TransferListener from '@/components/server/TransferListener';
import React, { useEffect, useState } from 'react';
import { Route, Switch, useRouteMatch } from 'react-router-dom';
import TransitionRouter from '@/TransitionRouter';
import WebsocketHandler from '@/components/server/WebsocketHandler';
import { ServerContext } from '@/state/server';
import Spinner from '@/components/elements/Spinner';
import { NotFound, ServerError } from '@/components/elements/ScreenBlock';
import { httpErrorToHuman } from '@/api/http';
import { useStoreState } from 'easy-peasy';
import InstallListener from '@/components/server/InstallListener';
import ErrorBoundary from '@/components/elements/ErrorBoundary';
import { useLocation } from 'react-router';
import ConflictStateRenderer from '@/components/server/ConflictStateRenderer';
import PermissionRoute from '@/components/elements/PermissionRoute';
import routes from '@/routers/routes';
import AppLayout from '@/components/nocturne/AppLayout';
import ServerSidebar from '@/components/nocturne/ServerSidebar';
import SidebarServers from '@/components/nocturne/SidebarServers';
import { Crumb } from '@/components/nocturne/Breadcrumbs';
import { t } from '@/nocturne/strings';

export default () => {
    const match = useRouteMatch<{ id: string }>();
    const location = useLocation();

    const rootAdmin = useStoreState((state) => state.user.data!.rootAdmin);
    const [error, setError] = useState('');

    const id = ServerContext.useStoreState((state) => state.server.data?.id);
    const uuid = ServerContext.useStoreState((state) => state.server.data?.uuid);
    const name = ServerContext.useStoreState((state) => state.server.data?.name);
    const inConflictState = ServerContext.useStoreState((state) => state.server.inConflictState);
    const getServer = ServerContext.useStoreActions((actions) => actions.server.getServer);
    const clearServerState = ServerContext.useStoreActions((actions) => actions.clearServerState);

    const to = (value: string, url = false) => {
        if (value === '/') {
            return url ? match.url : match.path;
        }
        return `${(url ? match.url : match.path).replace(/\/*$/, '')}/${value.replace(/^\/+/, '')}`;
    };

    useEffect(
        () => () => {
            clearServerState();
        },
        []
    );

    useEffect(() => {
        setError('');

        getServer(match.params.id).catch((error) => {
            console.error(error);
            setError(httpErrorToHuman(error));
        });

        return () => {
            clearServerState();
        };
    }, [match.params.id]);

    // Fil d'Ariane : Mes serveurs › <serveur> › <page>
    const breadcrumbs: Crumb[] = [{ label: t('nav.dashboard'), to: '/' }];
    if (name) {
        const sub = location.pathname.slice(match.url.replace(/\/*$/, '').length).replace(/\/+$/, '') || '/';
        breadcrumbs.push({ label: name, to: to('/', true) });

        if (/^\/files\/(edit|new)/.test(sub)) {
            breadcrumbs.push({ label: t('server./files'), to: to('/files', true) });
            breadcrumbs.push({ label: t('server.files.edit') });
        } else if (/^\/schedules\/[^/]+/.test(sub)) {
            breadcrumbs.push({ label: t('server./schedules'), to: to('/schedules', true) });
            breadcrumbs.push({ label: t('server.schedules.edit') });
        } else {
            const route = routes.server.find((r) => r.path === sub && !!r.name);
            if (route) breadcrumbs.push({ label: t(`server.${route.path}`, route.name) });
        }
    }

    const sidebar = (
        <>
            <ServerSidebar to={to} />
            <SidebarServers />
        </>
    );

    return (
        <React.Fragment key={'server-router'}>
            <AppLayout sidebar={sidebar} breadcrumbs={breadcrumbs}>
                {!uuid || !id ? (
                    error ? (
                        <ServerError message={error} />
                    ) : (
                        <Spinner size={'large'} centered />
                    )
                ) : (
                    <>
                        <InstallListener />
                        <TransferListener />
                        <WebsocketHandler />
                        {inConflictState &&
                        (!rootAdmin || (rootAdmin && !location.pathname.endsWith(`/server/${id}`))) ? (
                            <ConflictStateRenderer />
                        ) : (
                            <ErrorBoundary>
                                <TransitionRouter>
                                    <Switch location={location}>
                                        {routes.server.map(({ path, permission, component: Component }) => (
                                            <PermissionRoute key={path} permission={permission} path={to(path)} exact>
                                                <Spinner.Suspense>
                                                    <Component />
                                                </Spinner.Suspense>
                                            </PermissionRoute>
                                        ))}
                                        <Route path={'*'} component={NotFound} />
                                    </Switch>
                                </TransitionRouter>
                            </ErrorBoundary>
                        )}
                    </>
                )}
            </AppLayout>
        </React.Fragment>
    );
};
