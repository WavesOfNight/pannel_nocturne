import React, { useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faSearch } from '@fortawesome/free-solid-svg-icons';
import useEventListener from '@/plugins/useEventListener';
import SearchModal from '@/components/dashboard/search/SearchModal';
import { t } from '@/nocturne/strings';

const isMac = typeof navigator !== 'undefined' && /Mac|iPhone|iPad/.test(navigator.platform || '');

export default () => {
    const [visible, setVisible] = useState(false);

    useEventListener('keydown', (e: KeyboardEvent) => {
        if (['input', 'textarea'].indexOf(((e.target as HTMLElement).tagName || 'input').toLowerCase()) < 0) {
            if (!visible && (e.metaKey || e.ctrlKey) && e.key.toLowerCase() === '/') {
                e.preventDefault();
                setVisible(true);
            }
        }
    });

    return (
        <>
            {visible && <SearchModal appear visible={visible} onDismissed={() => setVisible(false)} />}
            <button
                type={'button'}
                onClick={() => setVisible(true)}
                className={
                    'group hidden h-10 w-full max-w-sm items-center gap-3 rounded-lg border border-white/[0.06] bg-neutral-900/60 px-3 text-sm text-neutral-400 transition-colors duration-150 hover:border-primary-500/40 hover:text-neutral-200 sm:flex'
                }
            >
                <FontAwesomeIcon
                    icon={faSearch}
                    className={'text-neutral-500 transition-colors duration-150 group-hover:text-primary-300'}
                />
                <span className={'flex-1 truncate text-left'}>{t('nav.search')}</span>
                <kbd
                    className={
                        'hidden rounded border border-white/10 bg-white/5 px-1.5 py-0.5 font-mono text-[0.65rem] text-neutral-400 md:inline'
                    }
                >
                    {isMac ? '⌘' : 'Ctrl'} /
                </kbd>
            </button>
            <button
                type={'button'}
                onClick={() => setVisible(true)}
                className={'nc-icon-btn w-10 flex-shrink-0 px-0 sm:hidden'}
                aria-label={t('nav.search')}
            >
                <FontAwesomeIcon icon={faSearch} />
            </button>
        </>
    );
};
