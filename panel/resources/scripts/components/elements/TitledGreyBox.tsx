import React, { memo } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconProp } from '@fortawesome/fontawesome-svg-core';
import isEqual from 'react-fast-compare';
import classNames from 'classnames';

interface Props {
    icon?: IconProp;
    title: string | React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

const TitledGreyBox = ({ icon, title, children, className }: Props) => (
    <div className={classNames('nc-card', className)}>
        <div className={'border-b border-white/[0.05] px-4 py-3'}>
            {typeof title === 'string' ? (
                <p className={'flex items-center text-sm font-medium text-neutral-100'}>
                    {icon && (
                        <span
                            className={
                                'mr-2.5 flex h-7 w-7 items-center justify-center rounded-lg bg-primary-500/15 text-xs text-primary-300'
                            }
                        >
                            <FontAwesomeIcon icon={icon} />
                        </span>
                    )}
                    {title}
                </p>
            ) : (
                title
            )}
        </div>
        <div className={'p-4'}>{children}</div>
    </div>
);

export default memo(TitledGreyBox, isEqual);
