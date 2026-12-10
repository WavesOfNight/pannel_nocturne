import React, { useEffect, useRef } from 'react';
import { ServerContext } from '@/state/server';
import { SocketEvent } from '@/components/server/events';
import useWebsocketEvent from '@/plugins/useWebsocketEvent';
import { Line } from 'react-chartjs-2';
import { gradientFill, useChart, useChartTickLabel } from '@/components/server/console/chart';
import { bytesToString } from '@/lib/formatters';
import { theme } from 'twin.macro';
import ChartBlock from '@/components/server/console/ChartBlock';
import { t } from '@/nocturne/strings';

const Legend = ({ color, label }: { color: string; label: string }) => (
    <span className={'flex items-center gap-1.5 text-xs text-neutral-400'}>
        <span className={'h-2 w-2 rounded-full'} style={{ backgroundColor: color }} />
        {label}
    </span>
);

export default () => {
    const status = ServerContext.useStoreState((state) => state.status.value);
    const limits = ServerContext.useStoreState((state) => state.server.data!.limits);
    const previous = useRef<Record<'tx' | 'rx', number>>({ tx: -1, rx: -1 });

    const inbound = theme('colors.sky.400');
    const outbound = theme('colors.accent.400');

    const cpu = useChartTickLabel('CPU', limits.cpu, '%', 2, theme('colors.primary.400'));
    const memory = useChartTickLabel('Memory', limits.memory, 'MiB', undefined, theme('colors.accent.500'));
    const network = useChart('Network', {
        sets: 2,
        options: {
            scales: {
                y: {
                    ticks: {
                        callback(value) {
                            return bytesToString(typeof value === 'string' ? parseInt(value, 10) : value);
                        },
                    },
                },
            },
        },
        callback(opts, index) {
            // Le premier jeu de données reçoit le trafic sortant (tx), le second l'entrant (rx).
            return {
                ...opts,
                label: !index ? 'Network Out' : 'Network In',
                borderColor: !index ? outbound : inbound,
                backgroundColor: gradientFill(!index ? outbound : inbound),
            };
        },
    });

    useEffect(() => {
        if (status === 'offline') {
            cpu.clear();
            memory.clear();
            network.clear();
        }
    }, [status]);

    useWebsocketEvent(SocketEvent.STATS, (data: string) => {
        let values: any = {};
        try {
            values = JSON.parse(data);
        } catch (e) {
            return;
        }
        cpu.push(values.cpu_absolute);
        memory.push(Math.floor(values.memory_bytes / 1024 / 1024));
        network.push([
            previous.current.tx < 0 ? 0 : Math.max(0, values.network.tx_bytes - previous.current.tx),
            previous.current.rx < 0 ? 0 : Math.max(0, values.network.rx_bytes - previous.current.rx),
        ]);

        previous.current = { tx: values.network.tx_bytes, rx: values.network.rx_bytes };
    });

    return (
        <>
            <ChartBlock title={t('console.chart.cpu')}>
                <Line {...cpu.props} />
            </ChartBlock>
            <ChartBlock title={t('console.chart.memory')}>
                <Line {...memory.props} />
            </ChartBlock>
            <ChartBlock
                title={t('console.chart.network')}
                legend={
                    <span className={'flex items-center gap-3'}>
                        <Legend color={inbound} label={t('console.chart.inbound')} />
                        <Legend color={outbound} label={t('console.chart.outbound')} />
                    </span>
                }
            >
                <Line {...network.props} />
            </ChartBlock>
        </>
    );
};
