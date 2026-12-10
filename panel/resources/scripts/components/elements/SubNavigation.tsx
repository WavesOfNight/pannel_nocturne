import styled from 'styled-components/macro';
import tw from 'twin.macro';

// N'est plus utilisée par le thème (remplacée par la barre latérale) mais
// conservée et restylée pour rester compatible avec d'éventuels addons.
const SubNavigation = styled.div`
    ${tw`w-full overflow-x-auto`};

    & > div {
        ${tw`flex items-center text-sm mx-auto px-4 py-2 gap-1`};
        max-width: 1400px;

        & > a,
        & > div {
            ${tw`inline-block py-2 px-3 rounded-lg text-neutral-300 no-underline whitespace-nowrap transition-all duration-150`};

            &:hover {
                ${tw`text-neutral-50 bg-neutral-700`};
            }

            &:active,
            &.active {
                ${tw`text-white bg-primary-500`};
            }
        }
    }
`;

export default SubNavigation;
