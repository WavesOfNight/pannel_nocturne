import React from 'react';
import { useStoreState } from 'easy-peasy';
import { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import {
    faArchive,
    faClock,
    faCog,
    faDatabase,
    faFolderOpen,
    faHistory,
    faNetworkWired,
    faPlayCircle,
    faPuzzlePiece,
    faServer,
    faTerminal,
    faTools,
    faUsers,
} from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { ServerContext } from '@/state/server';
import routes from '@/routers/routes';
import { ip } from '@/lib/formatters';
import { SidebarLink, SidebarSection } from '@/components/nocturne/Sidebar';
import StatusBadge from '@/components/nocturne/StatusBadge';
import { resolveServerStatus } from '@/components/nocturne/serverStatus';
import CopyOnClick from '@/components/elements/CopyOnClick';
import { t } from '@/nocturne/strings';

const icons: Record<string, IconDefinition> = {
    '/': faTerminal,
    '/files': faFolderOpen,
    '/databases': faDatabase,
    '/schedules': faClock,
    '/users': faUsers,
    '/backups': faArchive,
    '/network': faNetworkWired,
    '/startup': faPlayCircle,
    '/settings': faCog,
    '/activity': faHistory,
};

// Regroupement logique des pages serveur. Toute route nommée qui n'apparaît
// pas ici (ex. ajoutée par un addon) est automatiquement listée dans "Autres".
const groups: { title: string; paths: string[] }[] = [
    { title: 'section.server', paths: ['/', '/activity'] },
    { title: 'section.manage', paths: ['/files', '/databases', '/backups'] },
    { title: 'section.configuration', paths: ['/network', '/startup', '/schedules', '/users', '/settings'] },
];

const hasPermission = (userPermissions: string[], permission: string | string[] | null): boolean => {
    if (!permission) return true;
    if (userPermissions[0] === '*') return true;

    return (Array.isArray(permission) ? permission : [permission]).some(
        (p) =>
            (p.endsWith('.*') && userPermissions.filter((up) => up.startsWith(p.split('.')[0])).length > 0) ||
            userPermissions.indexOf(p) >= 0
    );
};

interface Props {
    to: (value: string, url?: boolean) => string;
    onNavigate?: () => void;
}

const ServerHeader = () => {
    const server = ServerContext.useStoreState((state) => state.server.data);
    const power = ServerContext.useStoreState((state) => state.status.value);
    const allocation = ServerContext.useStoreState((state) => {
        const match = state.server.data?.allocations.find((a) => a.isDefault);

        return !match ? null : `${match.alias || ip(match.ip)}:${match.port}`;
    });

    if (!server) {
        return <div className={'mx-1 mb-2 h-[5.5rem] animate-pulse rounded-xl bg-white/[0.04]'} />;
    }

    return (
        <div className={'nc-card mx-1 mb-2 p-3'}>
            <div className={'flex items-center gap-3'}>
                <span
                    className={
                        'flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-primary-500/15 text-primary-300'
                    }
                >
                    <FontAwesomeIcon icon={faServer} />
                </span>
                <div className={'min-w-0'}>
                    <p className={'truncate font-header font-medium text-white'} title={server.name}>
                        {server.name}
                    </p>
                    {allocation && (
                        <CopyOnClick text={allocation}>
                            <p className={'truncate font-mono text-xs text-neutral-400 hover:text-primary-300'}>
                                {allocation}
                            </p>
                        </CopyOnClick>
                    )}
                </div>
            </div>
            <div className={'mt-3'}>
                <StatusBadge status={resolveServerStatus(server, power)} />
            </div>
        </div>
    );
};

export default ({ to, onNavigate }: Props) => {
    const rootAdmin = useStoreState((state) => state.user.data!.rootAdmin);
    const serverId = ServerContext.useStoreState((state) => state.server.data?.internalId);
    const permissions = ServerContext.useStoreState((state) => state.server.permissions);

    const visible = routes.server.filter((route) => !!route.name && hasPermission(permissions, route.permission));
    const grouped = groups.reduce<string[]>((carry, group) => carry.concat(group.paths), []);
    const others = visible.filter((route) => grouped.indexOf(route.path) < 0);

    const renderLink = (route: typeof routes.server[number]) => (
        <SidebarLink
            key={route.path}
            to={to(route.path, true)}
            exact={route.exact}
            icon={icons[route.path] || faPuzzlePiece}
            onClick={onNavigate}
        >
            {t(`server.${route.path}`, route.name)}
        </SidebarLink>
    );

    return (
        <>
            <ServerHeader />
            {groups.map((group) => {
                const items = group.paths
                    .map((path) => visible.find((route) => route.path === path))
                    .filter((route): route is typeof routes.server[number] => !!route);

                if (!items.length) return null;

                return (
                    <SidebarSection key={group.title} title={t(group.title)}>
                        {items.map(renderLink)}
                    </SidebarSection>
                );
            })}
            {(others.length > 0 || rootAdmin) && (
                <SidebarSection title={t('section.other')}>
                    {others.map(renderLink)}
                    {rootAdmin && serverId && (
                        <SidebarLink href={`/admin/servers/view/${serverId}`} newTab icon={faTools}>
                            {t('nav.viewInAdmin')}
                        </SidebarLink>
                    )}
                </SidebarSection>
            )}
        </>
    );
};
