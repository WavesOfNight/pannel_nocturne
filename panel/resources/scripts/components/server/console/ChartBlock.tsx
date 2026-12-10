import React from 'react';
import classNames from 'classnames';
import styles from '@/components/server/console/style.module.css';

interface ChartBlockProps {
    title: string;
    legend?: React.ReactNode;
    children: React.ReactNode;
}

export default ({ title, legend, children }: ChartBlockProps) => (
    <div className={classNames(styles.chart_container, 'nc-card group')}>
        <div className={'flex items-center justify-between px-4 pb-1 pt-3'}>
            <h3
                className={
                    'font-header text-sm font-medium text-neutral-200 transition-colors duration-100 group-hover:text-white'
                }
            >
                {title}
            </h3>
            {legend && <div className={'flex items-center text-sm'}>{legend}</div>}
        </div>
        <div className={'z-10 px-2 pb-2'}>{children}</div>
    </div>
);
