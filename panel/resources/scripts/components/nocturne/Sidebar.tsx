import React from 'react';
import { NavLink } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import { faExternalLinkAlt } from '@fortawesome/free-solid-svg-icons';
import classNames from 'classnames';

export const SidebarSection = ({
    title,
    children,
    className,
}: {
    title: string;
    children: React.ReactNode;
    className?: string;
}) => (
    <div className={classNames('mt-6 first:mt-2', className)}>
        <p className={'nc-eyebrow mb-2 px-3'}>{title}</p>
        <nav className={'space-y-0.5'}>{children}</nav>
    </div>
);

interface LinkProps {
    icon: IconDefinition;
    children: React.ReactNode;
    /** Lien interne (react-router). */
    to?: string;
    exact?: boolean;
    /** Lien externe / hors SPA (ex. /admin). */
    href?: string;
    newTab?: boolean;
    isActive?: (match: unknown, location: { pathname: string }) => boolean;
    onClick?: () => void;
}

export const SidebarLink = ({ icon, children, to, exact, href, newTab, isActive, onClick }: LinkProps) => {
    const content = (
        <>
            <FontAwesomeIcon icon={icon} fixedWidth />
            <span className={'flex-1 truncate'}>{children}</span>
            {newTab && <FontAwesomeIcon icon={faExternalLinkAlt} className={'!w-3 opacity-50'} />}
        </>
    );

    if (href || !to) {
        return (
            <a
                href={href}
                className={'nc-side-link'}
                onClick={onClick}
                {...(newTab ? { target: '_blank', rel: 'noopener noreferrer' } : {})}
            >
                {content}
            </a>
        );
    }

    return (
        <NavLink
            to={to}
            exact={exact}
            className={'nc-side-link'}
            activeClassName={'active'}
            isActive={isActive as any}
            onClick={onClick}
        >
            {content}
        </NavLink>
    );
};
