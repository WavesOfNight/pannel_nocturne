import React, { useEffect, useRef, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faChevronRight, faEthernet, faServer } from '@fortawesome/free-solid-svg-icons';
import { Link } from 'react-router-dom';
import classNames from 'classnames';
import { Server } from '@/api/server/getServer';
import getServerResourceUsage, { ServerStats } from '@/api/server/getServerResourceUsage';
import { bytesToString, ip, mbToBytes } from '@/lib/formatters';
import StatusBadge, { NocturneStatus } from '@/components/nocturne/StatusBadge';
import UsageBar from '@/components/nocturne/UsageBar';
import { resolveServerStatus } from '@/components/nocturne/serverStatus';
import { t } from '@/nocturne/strings';

type Timer = ReturnType<typeof setInterval>;

interface MeterProps {
    label: string;
    value: string;
    limit: string;
    percent: number | null;
    alarm: boolean;
    tone?: 'primary' | 'accent' | 'sky';
    loading?: boolean;
}

const Meter = ({ label, value, limit, percent, alarm, tone, loading }: MeterProps) => (
    <div className={'min-w-0'}>
        <div className={'mb-1.5 flex items-baseline justify-between gap-2 text-xs'}>
            <span className={'nc-eyebrow !text-[0.62rem]'}>{label}</span>
            {loading ? (
                <span className={'h-3 w-10 animate-pulse rounded bg-white/[0.06]'} />
            ) : (
                <span className={classNames('truncate', alarm ? 'font-semibold text-red-300' : 'text-neutral-200')}>
                    {value}
                    <span className={'hidden text-neutral-500 2xl:inline'}> / {limit}</span>
                </span>
            )}
        </div>
        <UsageBar percent={loading ? 0 : percent} tone={tone} />
    </div>
);

interface Props {
    server: Server;
    className?: string;
    /** Remonte le statut calculé au tableau de bord (compteurs et filtres). */
    onStatus?: (uuid: string, status: NocturneStatus) => void;
}

export default ({ server, className, onStatus }: Props) => {
    const interval = useRef<Timer>(null) as React.MutableRefObject<Timer>;
    const [isSuspended, setIsSuspended] = useState(server.status === 'suspended');
    const [stats, setStats] = useState<ServerStats | null>(null);
    const [failed, setFailed] = useState(false);

    const getStats = () =>
        getServerResourceUsage(server.uuid)
            .then((data) => {
                setStats(data);
                setFailed(false);
            })
            .catch((error) => {
                console.error(error);
                setFailed(true);
            });

    useEffect(() => {
        setIsSuspended(stats?.isSuspended || server.status === 'suspended');
    }, [stats?.isSuspended, server.status]);

    useEffect(() => {
        // Don't waste a HTTP request if there is nothing important to show to the user because
        // the server is suspended.
        if (isSuspended || server.isNodeUnderMaintenance) return;

        getStats().then(() => {
            interval.current = setInterval(() => getStats(), 30000);
        });

        return () => {
            interval.current && clearInterval(interval.current);
        };
    }, [isSuspended, server.isNodeUnderMaintenance]);

    const status = resolveServerStatus(server, stats?.status, { suspended: isSuspended, error: failed && !stats });

    useEffect(() => {
        onStatus && onStatus(server.uuid, status);
    }, [status]);

    const memoryLimitBytes = mbToBytes(server.limits.memory);
    const diskLimitBytes = mbToBytes(server.limits.disk);

    const percent = {
        cpu: stats && server.limits.cpu > 0 ? (stats.cpuUsagePercent / server.limits.cpu) * 100 : null,
        memory: stats && server.limits.memory > 0 ? (stats.memoryUsageInBytes / memoryLimitBytes) * 100 : null,
        disk: stats && server.limits.disk > 0 ? (stats.diskUsageInBytes / diskLimitBytes) * 100 : null,
    };

    // Seuil d'alerte identique au thème d'origine (90 %).
    const alarms = {
        cpu: (percent.cpu || 0) >= 90,
        memory: (percent.memory || 0) >= 90,
        disk: (percent.disk || 0) >= 90,
    };

    const unlimited = t('dashboard.unlimited');
    const diskLimit = server.limits.disk !== 0 ? bytesToString(diskLimitBytes) : unlimited;
    const memoryLimit = server.limits.memory !== 0 ? bytesToString(memoryLimitBytes) : unlimited;
    const cpuLimit = server.limits.cpu !== 0 ? server.limits.cpu + ' %' : unlimited;

    const allocation = server.allocations
        .filter((alloc) => alloc.isDefault)
        .map((allocation) => `${allocation.alias || ip(allocation.ip)}:${allocation.port}`)[0];

    const showMeters = !isSuspended && !server.isNodeUnderMaintenance;
    const loading = showMeters && !stats && !failed;

    return (
        <Link
            to={`/server/${server.id}`}
            className={classNames(
                'nc-card nc-card-hover group grid grid-cols-12 items-center gap-x-4 gap-y-4 p-4 no-underline sm:px-5',
                className
            )}
        >
            {/* Nom & description */}
            <div className={'col-span-12 flex min-w-0 items-center gap-3 md:col-span-6 xl:col-span-4'}>
                <span
                    className={
                        'flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-primary-500/15 text-primary-300 transition-colors duration-200 group-hover:bg-primary-500 group-hover:text-white'
                    }
                >
                    <FontAwesomeIcon icon={faServer} />
                </span>
                <div className={'min-w-0 flex-1'}>
                    <p className={'truncate font-header text-base font-medium text-neutral-50'}>{server.name}</p>
                    {server.description ? (
                        <p className={'truncate text-xs text-neutral-400'}>{server.description}</p>
                    ) : (
                        <p className={'truncate text-xs text-neutral-500'}>{server.node}</p>
                    )}
                </div>
                <StatusBadge status={status} className={'md:hidden'} />
            </div>

            {/* Adresse */}
            <div className={'col-span-12 flex min-w-0 items-center gap-2 sm:col-span-4 md:col-span-3 xl:col-span-2'}>
                <FontAwesomeIcon icon={faEthernet} className={'flex-shrink-0 text-neutral-500'} />
                <span className={'truncate text-sm tabular-nums text-neutral-300'} title={allocation}>
                    {allocation || 'n/a'}
                </span>
            </div>

            {/* Statut (tablette / ordinateur) */}
            <div className={'hidden items-center justify-end gap-3 md:col-span-3 md:flex xl:order-last xl:col-span-2'}>
                <StatusBadge status={status} />
                <FontAwesomeIcon
                    icon={faChevronRight}
                    className={
                        'h-3 w-3 text-neutral-500 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-primary-300'
                    }
                />
            </div>

            {/* Ressources */}
            <div className={'col-span-12 grid grid-cols-3 gap-3 sm:col-span-8 md:col-span-12 xl:col-span-4'}>
                {showMeters ? (
                    <>
                        <Meter
                            label={t('resource.cpu')}
                            value={stats ? `${stats.cpuUsagePercent.toFixed(1).replace('.', ',')} %` : '—'}
                            limit={cpuLimit}
                            percent={percent.cpu}
                            alarm={alarms.cpu}
                            loading={loading}
                        />
                        <Meter
                            label={t('resource.memory')}
                            value={stats ? bytesToString(stats.memoryUsageInBytes) : '—'}
                            limit={memoryLimit}
                            percent={percent.memory}
                            alarm={alarms.memory}
                            tone={'accent'}
                            loading={loading}
                        />
                        <Meter
                            label={t('resource.disk')}
                            value={stats ? bytesToString(stats.diskUsageInBytes) : '—'}
                            limit={diskLimit}
                            percent={percent.disk}
                            alarm={alarms.disk}
                            tone={'sky'}
                            loading={loading}
                        />
                    </>
                ) : (
                    <p className={'col-span-3 text-xs text-neutral-500'}>
                        {cpuLimit} CPU · {memoryLimit} RAM · {diskLimit}
                    </p>
                )}
            </div>
        </Link>
    );
};
