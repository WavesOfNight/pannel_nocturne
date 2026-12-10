import React, { forwardRef } from 'react';
import { Form } from 'formik';
import FlashMessageRender from '@/components/FlashMessageRender';
import tw from 'twin.macro';
import { BrandMark, useBrandName } from '@/components/nocturne/BrandLogo';
import config from '@/nocturne/config';
import { t } from '@/nocturne/strings';

type Props = React.DetailedHTMLProps<React.FormHTMLAttributes<HTMLFormElement>, HTMLFormElement> & {
    title?: string;
};

export default forwardRef<HTMLFormElement, Props>(({ title, ...props }, ref) => {
    const name = useBrandName();

    return (
        <div className={'flex min-h-screen w-full flex-col items-center justify-center px-4 py-10'}>
            <div className={'w-full max-w-md'}>
                <div className={'mb-8 flex flex-col items-center text-center'}>
                    <BrandMark className={'!h-14 !w-14 !rounded-2xl text-2xl'} />
                    <p className={'mt-4 font-header text-2xl font-semibold text-white'}>{name}</p>
                    {title && <h2 className={'mt-1 text-sm font-normal text-neutral-400'}>{title}</h2>}
                </div>
                <FlashMessageRender css={tw`mb-3`} />
                <Form {...props} ref={ref}>
                    <div className={'nc-card w-full p-6 sm:p-8'}>{props.children}</div>
                </Form>
                <div className={'mt-6 text-center text-xs text-neutral-500'}>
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
            </div>
        </div>
    );
});
