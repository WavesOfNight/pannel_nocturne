import styled from 'styled-components/macro';
import { breakpoint } from '@/theme';
import tw from 'twin.macro';

// Conteneur aligné sur la barre du haut et le fil d'Ariane du thème.
const ContentContainer = styled.div`
    ${tw`w-full mx-auto px-4`};
    max-width: 1400px;

    ${breakpoint('sm')`
        ${tw`px-6`};
    `};

    ${breakpoint('lg')`
        ${tw`px-8`};
    `};
`;
ContentContainer.displayName = 'ContentContainer';

export default ContentContainer;
