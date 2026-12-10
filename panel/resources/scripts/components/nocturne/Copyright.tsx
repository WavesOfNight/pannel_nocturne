import React from 'react';
import classNames from 'classnames';
import config from '@/nocturne/config';

/**
 * Pied de page : « © 2026 Sata » (lien vers le site de la marque) + texte libre facultatif.
 * Tout se règle dans resources/scripts/nocturne/config.ts → footer.
 */
export default ({ className }: { className?: string }) => {
    const { copyright, text } = config.footer;
    const year = new Date().getFullYear();
    const years = copyright.since && copyright.since < year ? `${copyright.since} - ${year}` : `${year}`;

    return (
        <div className={classNames('text-center text-xs text-neutral-500', className)}>
            <p className={'text-neutral-500'}>
                &copy; {years}&nbsp;
                {copyright.url ? (
                    <a
                        href={copyright.url}
                        target={'_blank'}
                        rel={'noopener noreferrer'}
                        className={'font-medium text-neutral-300 no-underline transition-colors hover:text-primary-300'}
                    >
                        {copyright.name}
                    </a>
                ) : (
                    <span className={'font-medium text-neutral-300'}>{copyright.name}</span>
                )}
            </p>
            {text && <p className={'mt-1 text-neutral-500'}>{text}</p>}
        </div>
    );
};
