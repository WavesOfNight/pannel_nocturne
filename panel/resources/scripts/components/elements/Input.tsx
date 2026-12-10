import styled, { css } from 'styled-components/macro';
import tw from 'twin.macro';

export interface Props {
    isLight?: boolean;
    hasError?: boolean;
}

// Le thème étant entièrement sombre, la variante "light" (pages de connexion)
// reprend simplement le style standard.
const light = css<Props>`
    &:disabled {
        ${tw`opacity-60`};
    }
`;

const checkboxStyle = css<Props>`
    ${tw`bg-neutral-800 cursor-pointer appearance-none inline-block align-middle select-none flex-shrink-0 w-4 h-4 text-primary-500 border border-neutral-500 rounded`};
    color-adjust: exact;
    background-origin: border-box;
    transition: all 75ms linear, box-shadow 25ms linear;

    &:checked {
        ${tw`border-transparent bg-no-repeat bg-center`};
        background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M5.707 7.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4a1 1 0 0 0-1.414-1.414L7 8.586 5.707 7.293z'/%3e%3c/svg%3e");
        background-color: currentColor;
        background-size: 100% 100%;
    }

    &:focus {
        ${tw`outline-none border-primary-400`};
        box-shadow: 0 0 0 3px rgba(93, 106, 240, 0.3);
    }
`;

const inputStyle = css<Props>`
    // Reset to normal styling.
    resize: none;
    ${tw`appearance-none outline-none w-full min-w-0`};
    ${tw`px-4 py-3 border rounded-lg text-sm transition-all duration-150`};
    ${tw`text-neutral-100 shadow-none focus:ring-0`};
    background-color: rgba(12, 14, 35, 0.75);
    border-color: rgba(255, 255, 255, 0.07);

    &::placeholder {
        ${tw`text-neutral-500`};
    }

    &:hover:not(:disabled) {
        border-color: rgba(255, 255, 255, 0.14);
    }

    & + .input-help {
        ${tw`mt-1.5 text-xs`};
        ${(props) => (props.hasError ? tw`text-red-300` : tw`text-neutral-400`)};
    }

    &:required,
    &:invalid {
        ${tw`shadow-none`};
    }

    &:not(:disabled):not(:read-only):focus {
        border-color: #7d87f8;
        box-shadow: 0 0 0 3px rgba(93, 106, 240, 0.25);
        ${(props) =>
            props.hasError &&
            css`
                border-color: #fb7185;
                box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.25);
            `};
    }

    &:disabled {
        ${tw`opacity-60 cursor-not-allowed`};
    }

    ${(props) => props.isLight && light};
    ${(props) =>
        props.hasError &&
        css`
            ${tw`text-red-100`};
            border-color: rgba(244, 63, 94, 0.6);
        `};
`;

const Input = styled.input<Props>`
    &:not([type='checkbox']):not([type='radio']) {
        ${inputStyle};
    }

    &[type='checkbox'],
    &[type='radio'] {
        ${checkboxStyle};

        &[type='radio'] {
            ${tw`rounded-full`};
        }
    }
`;
const Textarea = styled.textarea<Props>`
    ${inputStyle}
`;

export { Textarea };
export default Input;
