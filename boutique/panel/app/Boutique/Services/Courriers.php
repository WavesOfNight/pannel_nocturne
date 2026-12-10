<?php

namespace Pterodactyl\Boutique\Services;

use Illuminate\Support\Facades\Notification;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Notifications\Courrier;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Models\User;

/**
 * Textes des e-mails envoyés aux clients et aux administrateurs.
 */
class Courriers
{
    public function __construct(private Reglages $reglages)
    {
    }

    public function serveurPret(Abonnement $abonnement): void
    {
        $server = $abonnement->server;
        $jeu = $abonnement->egg?->name;

        $this->envoyer($abonnement, new Courrier(
            'Ton serveur « ' . $abonnement->nom_serveur . ' » est prêt',
            [
                'Merci pour ta commande ! Ton paiement de ' . $abonnement->prixTexte() . ' pour l’offre « ' . $abonnement->offre_nom . ' » a bien été reçu.',
                'Ton serveur' . ($jeu ? ' ' . $jeu : '') . ' a été créé. Son installation se termine en ce moment : il sera prêt à jouer d’ici quelques minutes.',
            ],
            $server !== null ? ['Ouvrir mon serveur', url('/server/' . $server->uuidShort)] : ['Ouvrir le panel', url('/')],
            [
                'Prochain renouvellement : ' . Format::date($abonnement->fin_periode) . ' (' . $abonnement->prixTexte() . ' par ' . $abonnement->periodeTexte() . ').',
                'Tu peux suivre ou résilier ton abonnement à tout moment depuis « Mes abonnements » : ' . route('boutique.abonnements'),
            ],
            'success'
        ));
    }

    public function creationEnAttente(Abonnement $abonnement): void
    {
        $this->envoyer($abonnement, new Courrier(
            'Paiement reçu — ton serveur est en préparation',
            [
                'Merci pour ta commande ! Ton paiement de ' . $abonnement->prixTexte() . ' pour l’offre « ' . $abonnement->offre_nom . ' » a bien été reçu.',
                'La création automatique de ton serveur n’a pas pu aboutir tout de suite. Notre équipe a été prévenue et s’en occupe : tu recevras un e-mail dès qu’il sera prêt.',
            ],
            ['Voir mes abonnements', route('boutique.abonnements')],
            $this->contact()
        ));
    }

    public function paiementRecu(Abonnement $abonnement): void
    {
        $this->envoyer($abonnement, new Courrier(
            'Paiement reçu — ' . $abonnement->offre_nom,
            [
                'Ton paiement de ' . $abonnement->prixTexte() . ' pour l’offre « ' . $abonnement->offre_nom . ' » (serveur « ' . $abonnement->nom_serveur . ' ») a bien été reçu.',
                'Ton abonnement est renouvelé jusqu’au ' . Format::date($abonnement->fin_periode) . '.',
            ],
            ['Voir mes abonnements', route('boutique.abonnements')],
            ['Le reçu détaillé t’est envoyé par ' . $abonnement->nomFournisseur() . '.'],
            'success'
        ));
    }

    public function paiementEchoue(Abonnement $abonnement, ?string $lien): void
    {
        $suspension = $abonnement->fin_periode?->copy()->addHours($this->reglages->int('delai_suspension'));

        $this->envoyer($abonnement, new Courrier(
            'Échec du paiement de ton abonnement',
            [
                'Le dernier paiement de ton abonnement « ' . $abonnement->offre_nom . ' » (serveur « ' . $abonnement->nom_serveur . ' ») n’a pas pu être effectué.',
                $abonnement->fournisseur === 'paypal'
                    ? 'Vérifie le moyen de paiement associé à ton compte PayPal : une nouvelle tentative sera faite automatiquement.'
                    : 'Vérifie ta carte ou mets-la à jour : une nouvelle tentative sera faite automatiquement.',
                $suspension !== null
                    ? 'Sans paiement, ton serveur sera suspendu le ' . Format::date($suspension, true) . '. Tes fichiers seront conservés.'
                    : 'Sans paiement, ton serveur sera suspendu. Tes fichiers seront conservés.',
            ],
            [$lien !== null ? 'Régler le paiement' : 'Voir mes abonnements', $lien ?? route('boutique.abonnements')],
            $this->contact(),
            'error'
        ));
    }

    public function resiliation(Abonnement $abonnement): void
    {
        $lignes = ['La résiliation de ton abonnement « ' . $abonnement->offre_nom . ' » (serveur « ' . $abonnement->nom_serveur . ' ») est enregistrée : plus aucun prélèvement ne sera effectué.'];
        if ($abonnement->fin_periode !== null && $abonnement->fin_periode->isFuture()) {
            $lignes[] = 'Ton serveur reste disponible jusqu’au ' . Format::date($abonnement->fin_periode) . '. Pense à récupérer tes fichiers (sauvegardes, SFTP) d’ici là.';
        }

        $this->envoyer($abonnement, new Courrier(
            'Ton abonnement est résilié',
            $lignes,
            ['Voir mes abonnements', route('boutique.abonnements')],
            ['Tu changes d’avis ? Tu peux commander à nouveau à tout moment depuis la boutique.']
        ));
    }

    public function suspension(Abonnement $abonnement, bool $immediat): void
    {
        $jours = $this->reglages->int('delai_suppression');
        $raison = match (true) {
            $immediat => 'Ton abonnement « ' . $abonnement->offre_nom . ' » a été résilié : ton serveur « ' . $abonnement->nom_serveur . ' » vient d’être suspendu.',
            $abonnement->resilie_le !== null => 'Ton abonnement « ' . $abonnement->offre_nom . ' » est arrivé à son terme : ton serveur « ' . $abonnement->nom_serveur . ' » est maintenant suspendu.',
            default => 'Nous n’avons pas reçu le paiement de ton abonnement « ' . $abonnement->offre_nom . ' » : ton serveur « ' . $abonnement->nom_serveur . ' » est suspendu.',
        };

        $lignes = [$raison, $jours > 0
            ? 'Tes fichiers sont conservés pendant ' . $jours . ' jour' . ($jours > 1 ? 's' : '') . ', puis le serveur sera supprimé définitivement.'
            : 'Tes fichiers sont conservés pour le moment.'];
        if ($abonnement->resilie_le === null && !$immediat) {
            $lignes[] = 'Dès que le paiement sera reçu, ton serveur sera réactivé automatiquement.';
        }

        $this->envoyer($abonnement, new Courrier(
            'Ton serveur « ' . $abonnement->nom_serveur . ' » est suspendu',
            $lignes,
            $abonnement->resilie_le === null && !$immediat ? ['Voir mes abonnements', route('boutique.abonnements')] : ['Voir les offres', route('boutique.catalogue')],
            $this->contact(),
            'error'
        ));
    }

    public function reactivation(Abonnement $abonnement): void
    {
        $this->envoyer($abonnement, new Courrier(
            'Ton serveur « ' . $abonnement->nom_serveur . ' » est de nouveau actif',
            [
                'Ton paiement a bien été reçu : ton serveur « ' . $abonnement->nom_serveur . ' » est réactivé.',
                'Ton abonnement court maintenant jusqu’au ' . Format::date($abonnement->fin_periode) . '.',
            ],
            $abonnement->server !== null ? ['Ouvrir mon serveur', url('/server/' . $abonnement->server->uuidShort)] : ['Ouvrir le panel', url('/')],
            [],
            'success'
        ));
    }

    public function suppression(Abonnement $abonnement, string $nomServeur): void
    {
        $this->envoyer($abonnement, new Courrier(
            'Ton serveur « ' . $nomServeur . ' » a été supprimé',
            [
                'Ton abonnement « ' . $abonnement->offre_nom . ' » étant terminé, ton serveur « ' . $nomServeur . ' » et ses fichiers ont été supprimés.',
                'Merci de nous avoir fait confiance. Tu peux commander un nouveau serveur à tout moment.',
            ],
            ['Voir les offres', route('boutique.catalogue')]
        ));
    }

    /** Prévient tous les administrateurs qu'un serveur payé n'a pas pu être créé. */
    public function alerteAdministrateurs(Abonnement $abonnement): void
    {
        $admins = User::query()->where('root_admin', true)->get();
        if ($admins->isEmpty()) {
            return;
        }

        $courrier = new Courrier(
            '[Boutique] Serveur à créer — abonnement n°' . $abonnement->id,
            [
                'Un client a payé mais son serveur n’a pas pu être créé automatiquement.',
                'Client : ' . $abonnement->user->username . ' (' . $abonnement->user->email . ')',
                'Offre : ' . $abonnement->offre_nom . ' — Jeu : ' . ($abonnement->egg?->name ?? 'inconnu') . ' — Nom : ' . $abonnement->nom_serveur,
                'Erreur : ' . ($abonnement->erreur_creation ?? 'inconnue'),
            ],
            ['Ouvrir l’abonnement', route('admin.boutique.abonnements.show', $abonnement->id)],
            ['Corrige la cause (place sur les nœuds, ports libres, variables du jeu…) puis clique sur « Relancer la création ».'],
            'error'
        );

        try {
            Notification::send($admins, $courrier);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    private function envoyer(Abonnement $abonnement, Courrier $courrier): void
    {
        try {
            $abonnement->user->notify($courrier);
        } catch (\Throwable $exception) {
            // Un e-mail qui ne part pas ne doit jamais bloquer un paiement ou la création d'un serveur.
            report($exception);
        }
    }

    /** @return list<string> */
    private function contact(): array
    {
        $contact = $this->reglages->get('contact');

        return $contact !== '' ? ['Une question ? Écris-nous : ' . $contact] : [];
    }
}
