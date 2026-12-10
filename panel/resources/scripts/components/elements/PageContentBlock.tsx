import React, { useEffect } from 'react';
import ContentContainer from '@/components/elements/ContentContainer';
import { CSSTransition } from 'react-transition-group';
import tw from 'twin.macro';
import FlashMessageRender from '@/components/FlashMessageRender';
import config from '@/nocturne/config';
import { t } from '@/nocturne/strings';

export interface PageContentBlockProps {
    title?: string;
    className?: string;
    showFlashKey?: string;
}

const PageContentBlock: React.FC<PageContentBlockProps> = ({ title, showFlashKey, className, children }) => {
    useEffect(() => {
        if (title) {
            document.title = title;
        }
    }, [title]);

    return (
        <CSSTransition timeout={150} classNames={'fade'} appear in>
            <>
                <ContentContainer css={tw`my-4 sm:my-6`} className={className}>
                    {showFlashKey && <FlashMessageRender byKey={showFlashKey} css={tw`mb-4`} />}
                    {children}
                </ContentContainer>
                <ContentContainer css={tw`mt-10 mb-6`}>
                    <div className={'border-t border-white/[0.05] pt-5 text-center text-xs text-neutral-500'}>
                        <p className={'text-neutral-500'}>
                            &copy; 2015 - {new Date().getFullYear()}&nbsp;
                            <a
                                rel={'noopener nofollow noreferrer'}
                                href={'https://pterodactyl.io'}
                                target={'_blank'}
                                className={'text-neutral-400 no-underline hover:text-primary-300'}
                            >
                                {t('footer.copyright')}
                            </a>
                        </p>
                        {config.footer.text && <p className={'mt-1 text-neutral-500'}>{config.footer.text}</p>}
                    </div>
                </ContentContainer>
            </>
        </CSSTransition>
    );
};

export default PageContentBlock;
