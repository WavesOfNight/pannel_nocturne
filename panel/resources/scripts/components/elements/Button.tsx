import React from 'react';
import styled, { css } from 'styled-components/macro';
import tw from 'twin.macro';
import Spinner from '@/components/elements/Spinner';

interface Props {
    isLoading?: boolean;
    size?: 'xsmall' | 'small' | 'large' | 'xlarge';
    color?: 'green' | 'red' | 'primary' | 'grey';
    isSecondary?: boolean;
}

const ButtonStyle = styled.button<Omit<Props, 'isLoading'>>`
    ${tw`relative inline-block rounded-lg p-2 text-sm font-semibold transition-all duration-150 border`};

    ${(props) =>
        ((!props.isSecondary && !props.color) || props.color === 'primary') &&
        css<Props>`
            ${(props) => !props.isSecondary && tw`bg-primary-500 border-primary-500 border text-white`};
            ${(props) => !props.isSecondary && 'box-shadow: 0 6px 18px -6px rgba(93, 106, 240, 0.7);'};

            &:hover:not(:disabled) {
                ${tw`bg-primary-400 border-primary-400`};
            }
        `};

    ${(props) =>
        props.color === 'grey' &&
        css`
            ${tw`text-neutral-50`};
            background-color: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);

            &:hover:not(:disabled) {
                background-color: rgba(255, 255, 255, 0.1);
            }
        `};

    ${(props) =>
        props.color === 'green' &&
        css<Props>`
            ${tw`border-green-500 bg-green-500 text-white`};

            &:hover:not(:disabled) {
                ${tw`bg-green-400 border-green-400`};
            }

            ${(props) =>
                props.isSecondary &&
                css`
                    &:active:not(:disabled) {
                        ${tw`bg-green-600 border-green-600`};
                    }
                `};
        `};

    ${(props) =>
        props.color === 'red' &&
        css<Props>`
            ${tw`border-red-500 bg-red-500 text-white`};

            &:hover:not(:disabled) {
                ${tw`bg-red-400 border-red-400`};
            }

            ${(props) =>
                props.isSecondary &&
                css`
                    &:active:not(:disabled) {
                        ${tw`bg-red-600 border-red-600`};
                    }
                `};
        `};

    ${(props) => props.size === 'xsmall' && tw`px-2 py-1 text-xs`};
    ${(props) => (!props.size || props.size === 'small') && tw`px-4 py-2`};
    ${(props) => props.size === 'large' && tw`px-5 py-3 text-sm`};
    ${(props) => props.size === 'xlarge' && tw`px-5 py-3 w-full text-base`};

    ${(props) =>
        props.isSecondary &&
        css<Props>`
            ${tw`bg-transparent text-neutral-200`};
            border-color: rgba(255, 255, 255, 0.12);
            box-shadow: none;

            &:hover:not(:disabled) {
                ${tw`text-white`};
                border-color: rgba(255, 255, 255, 0.24);
                ${(props) => props.color === 'red' && tw`bg-red-500 border-red-500 text-white`};
                ${(props) => props.color === 'primary' && tw`bg-primary-500 border-primary-500 text-white`};
                ${(props) => props.color === 'green' && tw`bg-green-500 border-green-500 text-white`};
            }
        `};

    &:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        box-shadow: none;
    }
`;

type ComponentProps = Omit<JSX.IntrinsicElements['button'], 'ref' | keyof Props> & Props;

const Button: React.FC<ComponentProps> = ({ children, isLoading, ...props }) => (
    <ButtonStyle {...props}>
        {isLoading && (
            <div css={tw`flex absolute justify-center items-center w-full h-full left-0 top-0`}>
                <Spinner size={'small'} />
            </div>
        )}
        <span css={isLoading ? tw`text-transparent` : undefined}>{children}</span>
    </ButtonStyle>
);

type LinkProps = Omit<JSX.IntrinsicElements['a'], 'ref' | keyof Props> & Props;

const LinkButton: React.FC<LinkProps> = (props) => <ButtonStyle as={'a'} {...props} />;

export { LinkButton, ButtonStyle };
export default Button;
