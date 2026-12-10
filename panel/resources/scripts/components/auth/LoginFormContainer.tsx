import React, { forwardRef } from 'react';
import { Form } from 'formik';
import FlashMessageRender from '@/components/FlashMessageRender';
import tw from 'twin.macro';
import { BrandLockup } from '@/components/nocturne/BrandLogo';
import Copyright from '@/components/nocturne/Copyright';

type Props = React.DetailedHTMLProps<React.FormHTMLAttributes<HTMLFormElement>, HTMLFormElement> & {
    title?: string;
};

export default forwardRef<HTMLFormElement, Props>(({ title, ...props }, ref) => (
    <div className={'flex min-h-screen w-full flex-col items-center justify-center px-4 py-10'}>
        <div className={'w-full max-w-md'}>
            <div className={'mb-8 flex flex-col items-center text-center'}>
                <BrandLockup size={'lg'} vertical />
                {title && <h2 className={'mt-4 text-sm font-normal text-neutral-400'}>{title}</h2>}
            </div>
            <FlashMessageRender css={tw`mb-3`} />
            <Form {...props} ref={ref}>
                <div className={'nc-card w-full p-6 sm:p-8'}>{props.children}</div>
            </Form>
            <Copyright className={'mt-6'} />
        </div>
    </div>
));
