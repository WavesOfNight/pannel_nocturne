import { useEffect, useState } from 'react';

/**
 * État de Nocturne Boutique (module optionnel) : affiche ou non les liens « Boutique »,
 * « Mes abonnements » et « Créer un compte ». Sans la boutique, la requête renvoie la page
 * du panel (pas du JSON) : les liens restent simplement masqués.
 */
export interface EtatBoutique {
    boutique: boolean;
    inscription: boolean;
    accueil: boolean;
}

let requete: Promise<EtatBoutique | null> | null = null;

const charger = (): Promise<EtatBoutique | null> => {
    if (!requete) {
        requete = fetch('/boutique/statut.json', {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        })
            .then((reponse) => (reponse.ok ? reponse.json() : null))
            .then((donnees) => (donnees && typeof donnees.boutique === 'boolean' ? (donnees as EtatBoutique) : null))
            .catch(() => null);
    }

    return requete;
};

export default (): EtatBoutique | null => {
    const [etat, setEtat] = useState<EtatBoutique | null>(null);

    useEffect(() => {
        let actif = true;
        charger().then((resultat) => {
            if (actif) setEtat(resultat);
        });

        return () => {
            actif = false;
        };
    }, []);

    return etat;
};

/** Adresse de retour après connexion : uniquement une page de la boutique de ce site. */
export const suiteBoutique = (recherche: string): string | null => {
    const suite = new URLSearchParams(recherche).get('suite');

    return suite && /^\/(boutique|accueil)(\/[^\s\\]*)?(\?[^\s\\]*)?$/.test(suite) ? suite : null;
};
