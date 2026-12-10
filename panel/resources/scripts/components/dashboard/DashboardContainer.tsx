import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Server } from '@/api/server/getServer';
import getServers from '@/api/getServers';
import ServerRow from '@/components/dashboard/ServerRow';
import Spinner from '@/components/elements/Spinner';
import PageContentBlock from '@/components/elements/PageContentBlock';
import useFlash from '@/plugins/useFlash';
import { useStoreState } from 'easy-peasy';
import { usePersistedState } from '@/plugins/usePersistedState';
import useSWR from 'swr';
import { PaginatedResult } from '@/api/http';
import Pagination from '@/components/elements/Pagination';
import { useLocation } from 'react-router-dom';
import classNames from 'classnames';
import debounce from 'debounce';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import {
    faCheckCircle,
    faExclamationTriangle,
    faPowerOff,
    faSearch,
    faServer,
    faTimes,
} from '@fortawesome/free-solid-svg-icons';
import { NocturneStatus } from '@/components/nocturne/StatusBadge';
import { t } from '@/nocturne/strings';

type StatusFilter = 'all' | 'online' | 'offline';

const StatCard = ({
    icon,
    label,
    value,
    tone,
}: {
    icon: IconDefinition;
    label: string;
    value: React.ReactNode;
    tone: 'primary' | 'green' | 'red' | 'amber';
}) => {
    const tones = {
        primary: 'bg-primary-500 shadow-[0_8px_24px_-6px_rgba(93,106,240,0.75)]',
        green: 'bg-green-500 shadow-[0_8px_24px_-6px_rgba(16,185,129,0.6)]',
        red: 'bg-accent-500 shadow-[0_8px_24px_-6px_rgba(240,112,143,0.7)]',
        amber: 'bg-yellow-500 shadow-[0_8px_24px_-6px_rgba(245,158,11,0.6)]',
    };

    return (
        <div className={'nc-card flex items-center gap-4 p-4 sm:p-5'}>
            <span
                className={classNames(
                    'flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full text-white sm:h-12 sm:w-12',
                    tones[tone]
                )}
            >
                <FontAwesomeIcon icon={icon} />
            </span>
            <div className={'min-w-0'}>
                <p className={'font-header text-2xl font-semibold leading-none text-white'}>{value}</p>
                <p className={'mt-1.5 truncate text-xs text-neutral-400 sm:text-sm'}>{label}</p>
            </div>
        </div>
    );
};

const Segmented = <T extends string>({
    value,
    options,
    onChange,
}: {
    value: T;
    options: { value: T; label: string }[];
    onChange: (value: T) => void;
}) => (
    <div className={'inline-flex rounded-lg border border-white/[0.06] bg-neutral-900/60 p-1'}>
        {options.map((option) => (
            <button
                key={option.value}
                type={'button'}
                onClick={() => onChange(option.value)}
                className={classNames(
                    'whitespace-nowrap rounded-md px-3 py-1.5 text-sm transition-all duration-150',
                    value === option.value
                        ? 'bg-primary-500 text-white shadow-[0_4px_14px_-4px_rgba(93,106,240,0.8)]'
                        : 'text-neutral-400 hover:text-neutral-100'
                )}
            >
                {option.label}
            </button>
        ))}
    </div>
);

export default () => {
    const { search } = useLocation();
    const defaultPage = Number(new URLSearchParams(search).get('page') || '1');

    const [page, setPage] = useState(!isNaN(defaultPage) && defaultPage > 0 ? defaultPage : 1);
    const { clearFlashes, clearAndAddHttpError } = useFlash();
    const uuid = useStoreState((state) => state.user.data!.uuid);
    const rootAdmin = useStoreState((state) => state.user.data!.rootAdmin);
    const [showOnlyAdmin, setShowOnlyAdmin] = usePersistedState(`${uuid}:show_all_servers`, false);

    const [input, setInput] = useState('');
    const [query, setQuery] = useState('');
    const [statusFilter, setStatusFilter] = useState<StatusFilter>('all');
    const [statuses, setStatuses] = useState<Record<string, NocturneStatus>>({});

    const updateQuery = useMemo(() => debounce((value: string) => setQuery(value.trim()), 350), []);

    const { data: servers, error } = useSWR<PaginatedResult<Server>>(
        ['/api/client/servers', showOnlyAdmin && rootAdmin, page, query],
        () => getServers({ page, type: showOnlyAdmin && rootAdmin ? 'admin' : undefined, query: query || undefined })
    );

    useEffect(() => {
        setPage(1);
    }, [showOnlyAdmin, query]);

    useEffect(() => {
        if (!servers) return;
        if (servers.pagination.currentPage > 1 && !servers.items.length) {
            setPage(1);
        }
    }, [servers?.pagination.currentPage]);

    useEffect(() => {
        // Don't use react-router to handle changing this part of the URL, otherwise it
        // triggers a needless re-render. We just want to track this in the URL incase the
        // user refreshes the page.
        window.history.replaceState(null, document.title, `/${page <= 1 ? '' : `?page=${page}`}`);
    }, [page]);

    useEffect(() => {
        if (error) clearAndAddHttpError({ key: 'dashboard', error });
        if (!error) clearFlashes('dashboard');
    }, [error]);

    const onStatus = useCallback(
        (id: string, status: NocturneStatus) =>
            setStatuses((prev) => (prev[id] === status ? prev : { ...prev, [id]: status })),
        []
    );

    const counts = useMemo(() => {
        const result = { online: 0, offline: 0, other: 0 };
        (servers?.items || []).forEach((server) => {
            const status = statuses[server.uuid];
            if (!status || status === 'unknown') return;
            if (status === 'running') result.online++;
            else if (status === 'offline') result.offline++;
            else result.other++;
        });

        return result;
    }, [servers, statuses]);

    const matchesFilter = (server: Server): boolean => {
        if (statusFilter === 'all') return true;
        const status = statuses[server.uuid];

        return statusFilter === 'online' ? status === 'running' : status !== undefined && status !== 'running';
    };

    return (
        <PageContentBlock title={t('dashboard.title')} showFlashKey={'dashboard'}>
            {/* En-tête */}
            <div className={'mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between'}>
                <div>
                    <h1 className={'font-header text-2xl font-semibold text-white sm:text-3xl'}>
                        {showOnlyAdmin && rootAdmin ? t('dashboard.adminTitle') : t('dashboard.title')}
                    </h1>
                    <p className={'mt-1 text-sm text-neutral-400'}>{t('dashboard.subtitle')}</p>
                </div>
                {rootAdmin && (
                    <Segmented<'mine' | 'others'>
                        value={showOnlyAdmin ? 'others' : 'mine'}
                        onChange={(value) => setShowOnlyAdmin(value === 'others')}
                        options={[
                            { value: 'mine', label: t('dashboard.toggle.mine') },
                            { value: 'others', label: t('dashboard.toggle.others') },
                        ]}
                    />
                )}
            </div>

            {/* Statistiques */}
            <div className={'mb-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4'}>
                <StatCard
                    icon={faServer}
                    tone={'primary'}
                    label={t('dashboard.stat.total')}
                    value={servers ? servers.pagination.total : '—'}
                />
                <StatCard icon={faCheckCircle} tone={'green'} label={t('dashboard.stat.online')} value={counts.online} />
                <StatCard icon={faPowerOff} tone={'red'} label={t('dashboard.stat.offline')} value={counts.offline} />
                <StatCard
                    icon={faExclamationTriangle}
                    tone={'amber'}
                    label={t('dashboard.stat.other')}
                    value={counts.other}
                />
            </div>

            {/* Filtres */}
            <div className={'mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between'}>
                <div className={'relative w-full sm:max-w-sm'}>
                    <FontAwesomeIcon
                        icon={faSearch}
                        className={'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-500'}
                    />
                    <input
                        type={'text'}
                        value={input}
                        onChange={(e) => {
                            setInput(e.target.value);
                            updateQuery(e.target.value);
                        }}
                        placeholder={t('dashboard.filter.placeholder')}
                        className={
                            'h-11 w-full rounded-lg border border-white/[0.06] bg-neutral-900/60 pl-10 pr-10 text-sm text-neutral-100 placeholder-neutral-500 transition-colors duration-150 focus:border-primary-400 focus:ring-2 focus:ring-primary-500/30'
                        }
                    />
                    {input && (
                        <button
                            type={'button'}
                            onClick={() => {
                                setInput('');
                                updateQuery('');
                            }}
                            className={
                                'absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-md text-neutral-400 hover:bg-white/5 hover:text-white'
                            }
                        >
                            <FontAwesomeIcon icon={faTimes} />
                        </button>
                    )}
                </div>
                <Segmented<StatusFilter>
                    value={statusFilter}
                    onChange={setStatusFilter}
                    options={[
                        { value: 'all', label: t('dashboard.filter.all') },
                        { value: 'online', label: t('dashboard.filter.online') },
                        { value: 'offline', label: t('dashboard.filter.offline') },
                    ]}
                />
            </div>

            {/* Liste des serveurs */}
            {!servers ? (
                <Spinner centered size={'large'} />
            ) : (
                <Pagination data={servers} onPageSelect={setPage}>
                    {({ items }) =>
                        items.length > 0 ? (
                            <>
                                <div className={'grid gap-3'}>
                                    {items.map((server) => (
                                        <ServerRow
                                            key={server.uuid}
                                            server={server}
                                            onStatus={onStatus}
                                            className={matchesFilter(server) ? undefined : '!hidden'}
                                        />
                                    ))}
                                </div>
                                {items.every((server) => !matchesFilter(server)) && (
                                    <p className={'nc-card p-8 text-center text-sm text-neutral-400'}>
                                        {t('dashboard.empty.filter')}
                                    </p>
                                )}
                            </>
                        ) : (
                            <div className={'nc-card flex flex-col items-center p-10 text-center'}>
                                <span
                                    className={
                                        'mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary-500/15 text-xl text-primary-300'
                                    }
                                >
                                    <FontAwesomeIcon icon={faServer} />
                                </span>
                                <p className={'text-sm text-neutral-400'}>
                                    {query
                                        ? t('dashboard.empty.filter')
                                        : showOnlyAdmin
                                        ? t('dashboard.empty.others')
                                        : t('dashboard.empty.mine')}
                                </p>
                            </div>
                        )
                    }
                </Pagination>
            )}
        </PageContentBlock>
    );
};
