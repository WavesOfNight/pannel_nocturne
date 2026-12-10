import * as React from 'react';
import tw, { TwStyle } from 'twin.macro';
import styled from 'styled-components/macro';

export type FlashMessageType = 'success' | 'info' | 'warning' | 'error';

interface Props {
    title?: string;
    children: string;
    type?: FlashMessageType;
}

const palette: Record<FlashMessageType, { box: string; pill: TwStyle }> = {
    error: {
        box: 'background-color: rgba(244, 63, 94, 0.12); border-color: rgba(244, 63, 94, 0.35); color: #fecdd3;',
        pill: tw`bg-red-500 text-white`,
    },
    info: {
        box: 'background-color: rgba(93, 106, 240, 0.12); border-color: rgba(93, 106, 240, 0.35); color: #dfe3ff;',
        pill: tw`bg-primary-500 text-white`,
    },
    success: {
        box: 'background-color: rgba(16, 185, 129, 0.12); border-color: rgba(16, 185, 129, 0.35); color: #d1fae5;',
        pill: tw`bg-green-500 text-white`,
    },
    warning: {
        box: 'background-color: rgba(245, 158, 11, 0.12); border-color: rgba(245, 158, 11, 0.35); color: #fef3c7;',
        pill: tw`bg-yellow-500 text-neutral-900`,
    },
};

const Container = styled.div<{ $type?: FlashMessageType }>`
    ${tw`px-3 py-2.5 border items-center leading-normal rounded-xl flex w-full text-sm text-white`};
    ${(props) => (props.$type ? palette[props.$type].box : '')};
`;
Container.displayName = 'MessageBox.Container';

const MessageBox = ({ title, children, type }: Props) => (
    <Container css={tw`lg:inline-flex`} $type={type} role={'alert'}>
        {title && (
            <span
                className={'title'}
                css={[
                    tw`flex rounded-full uppercase px-2.5 py-1 text-xs font-bold mr-3 leading-none tracking-wide`,
                    type ? palette[type].pill : undefined,
                ]}
            >
                {title}
            </span>
        )}
        <span css={tw`mr-2 text-left flex-auto`}>{children}</span>
    </Container>
);
MessageBox.displayName = 'MessageBox';

export default MessageBox;
