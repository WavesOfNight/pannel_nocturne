import { Server } from '@/api/server/getServer';
import { NocturneStatus } from '@/components/nocturne/StatusBadge';

type PowerState = 'offline' | 'starting' | 'stopping' | 'running' | null | undefined;

/**
 * Calcule le statut à afficher pour un serveur en combinant son état côté
 * panel (suspendu, installation, transfert…) et son état d'alimentation
 * remonté par Wings.
 */
export const resolveServerStatus = (
    server: Pick<Server, 'status' | 'isTransferring' | 'isNodeUnderMaintenance'> | undefined,
    power: PowerState,
    options?: { suspended?: boolean; error?: boolean }
): NocturneStatus => {
    if (!server) return 'unknown';
    if (options?.suspended || server.status === 'suspended') return 'suspended';
    if (server.isNodeUnderMaintenance) return 'maintenance';
    if (server.isTransferring) return 'transferring';
    if (server.status) return server.status as NocturneStatus;
    if (options?.error) return 'error';
    if (power) return power;

    return 'unknown';
};
