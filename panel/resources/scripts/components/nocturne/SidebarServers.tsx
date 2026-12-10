import React from 'react';
import useSWR from 'swr';
import { NavLink } from 'react-router-dom';
import classNames from 'classnames';
import getServers from '@/api/getServers';
import { PaginatedResult } from '@/api/http';
import { Server } from '@/api/server/getServer';
import { SidebarSection } from '@/components/nocturne/Sidebar';
import { statusDotClass } from '@/components/nocturne/StatusBadge';
import { resolveServerStatus } from '@/components/nocturne/serverStatus';
import config from '@/nocturne/config';
import { t } from '@/nocturne/strings';

/**
 * Liste "Accès rapide" : les premiers serveurs de l'utilisateur, pour passer
 * de l'un à l'autre en un clic depuis n'importe quelle page.
 */
export default () => {
    const { data } = useSWR<PaginatedResult<Server>>(
        config.sidebar.showServerShortcuts ? 'nocturne:sidebar:servers' : null,
        () => getServers({ page: 1 }),
        { revalidateOnFocus: false }
    );

    if (!config.sidebar.showServerShortcuts || !data || data.items.length === 0) {
        return null;
    }

    return (
        <SidebarSection title={t('section.shortcuts')}>
            {data.items.slice(0, config.sidebar.serverShortcutsLimit).map((server) => {
                const status = resolveServerStatus(server, null);

                return (
                    <NavLink
                        key={server.uuid}
                        to={`/server/${server.id}`}
                        className={'nc-side-link'}
                        activeClassName={'active'}
                        title={server.name}
                    >
                        <span
                            className={
                                'relative flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-md bg-white/[0.06] text-[0.7rem] font-semibold uppercase text-neutral-200'
                            }
                        >
                            {server.name.trim()[0] || '#'}
                            {status !== 'unknown' && (
                                <span
                                    className={classNames(
                                        'absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full ring-2 ring-neutral-900',
                                        statusDotClass(status)
                                    )}
                                />
                            )}
                        </span>
                        <span className={'flex-1 truncate'}>{server.name}</span>
                    </NavLink>
                );
            })}
        </SidebarSection>
    );
};
