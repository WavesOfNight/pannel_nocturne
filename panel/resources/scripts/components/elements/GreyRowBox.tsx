import styled from 'styled-components/macro';
import tw from 'twin.macro';

export default styled.div<{ $hoverable?: boolean }>`
    ${tw`flex rounded-xl no-underline text-neutral-200 items-center p-4 border transition-all duration-150 overflow-hidden`};
    background-color: #171a3d;
    background-image: linear-gradient(135deg, rgba(30, 35, 80, 0.72) 0%, rgba(22, 25, 60, 0.72) 100%);
    border-color: rgba(255, 255, 255, 0.04);
    box-shadow: 0 10px 30px -14px rgba(0, 0, 0, 0.55);

    ${(props) =>
        props.$hoverable !== false &&
        `
        &:hover {
            border-color: rgba(93, 106, 240, 0.35);
        }
    `};

    & .icon {
        ${tw`rounded-xl w-12 h-12 flex items-center justify-center p-3 flex-shrink-0`};
        background-color: rgba(93, 106, 240, 0.15);
        color: #a0a9fd;
    }
`;
