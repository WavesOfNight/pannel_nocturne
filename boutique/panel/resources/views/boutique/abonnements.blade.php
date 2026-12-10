@extends('boutique.layout')

@php
    use Pterodactyl\Boutique\Format;
    use Pterodactyl\Boutique\Models\Abonnement;
    $page = 'abonnements';
@endphp

@section('titre', 'Mes abonnements')

@section('contenu')
    <section class="page-entete">
        <div class="conteneur">
            <span class="surtitre">Espace client</span>
            <h1>Mes abonnements</h1>
            <p>Suis tes serveurs, tes renouvellements et tes paiements. Tu peux résilier à tout moment.</p>
        </div>
    </section>

    <section class="conteneur abonnements">
        @forelse($abonnements as $abonnement)
            <article class="carte carte-corps">
                <div class="abonnement-entete">
                    <div class="serveur-icone">@include('boutique.partials.icone', ['nom' => 'jeu'])</div>
                    <div>
                        <h2>{{ $abonnement->nom_serveur }}</h2>
                        <small>{{ $abonnement->offre_nom }}{{ $abonnement->egg ? ' · ' . $abonnement->egg->name : '' }}</small>
                    </div>
                    <span class="statut statut-{{ $abonnement->couleurStatut() }}">{{ $abonnement->libelleStatut() }}</span>

                    <div class="abonnement-actions">
                        @if($abonnement->server && $abonnement->statut !== Abonnement::EXPIRE)
                            <a href="{{ url('/server/' . $abonnement->server->uuidShort) }}" class="bouton bouton-principal bouton-petit">
                                @include('boutique.partials.icone', ['nom' => 'console'])
                                Gérer le serveur
                            </a>
                        @endif
                        @if($abonnement->reprenable())
                            <form method="POST" action="{{ route('boutique.abonnements.reprendre', $abonnement->id) }}">
                                @csrf
                                <button type="submit" class="bouton bouton-secondaire bouton-petit">Reprendre l’abonnement</button>
                            </form>
                        @endif
                        @if($abonnement->resiliable())
                            <form method="POST" action="{{ route('boutique.abonnements.resilier', $abonnement->id) }}"
                                  onsubmit="return confirm('Résilier l’abonnement « {{ addslashes($abonnement->nom_serveur) }} » ?\n\nPlus aucun prélèvement ne sera fait. Le serveur restera disponible jusqu’à la fin de la période payée{{ $abonnement->fin_periode ? ' (' . Format::date($abonnement->fin_periode) . ')' : '' }}, puis il sera suspendu.');">
                                @csrf
                                <button type="submit" class="bouton bouton-danger bouton-petit">Résilier</button>
                            </form>
                        @endif
                        @if(in_array($abonnement->statut, [Abonnement::EXPIRE, Abonnement::TERMINE], true) && $abonnement->offre && $abonnement->offre->active)
                            <a href="{{ route('boutique.offre', $abonnement->offre->slug) }}" class="bouton bouton-secondaire bouton-petit">Commander à nouveau</a>
                        @endif
                    </div>
                </div>

                <div class="abonnement-infos">
                    <div class="info">
                        <small>Prix</small>
                        <strong>{{ $abonnement->prixTexte() }} / {{ $abonnement->periodeTexte() }}</strong>
                    </div>
                    <div class="info">
                        <small>
                            @if($abonnement->statut === Abonnement::ACTIF)
                                Prochain renouvellement
                            @elseif(in_array($abonnement->statut, [Abonnement::RESILIE, Abonnement::IMPAYE], true))
                                Serveur disponible jusqu’au
                            @else
                                Fin de période
                            @endif
                        </small>
                        <strong>{{ Format::date($abonnement->fin_periode) }}</strong>
                    </div>
                    <div class="info">
                        <small>Paiement</small>
                        <strong>{{ $abonnement->nomFournisseur() }}</strong>
                    </div>
                    <div class="info">
                        <small>Depuis le</small>
                        <strong>{{ Format::date($abonnement->created_at) }}</strong>
                    </div>
                </div>

                @if($abonnement->statut === Abonnement::IMPAYE)
                    <p class="abonnement-note">Le dernier paiement a échoué. Vérifie ton moyen de paiement chez {{ $abonnement->nomFournisseur() }} : sans paiement, le serveur sera suspendu après le {{ Format::date($abonnement->fin_periode) }}.</p>
                @elseif($abonnement->statut === Abonnement::EXPIRE)
                    <p class="abonnement-note">Ce serveur est suspendu{{ $abonnement->resilie_le ? ' : l’abonnement est terminé' : ' faute de paiement' }}. Tes fichiers sont conservés pour le moment.</p>
                @elseif($abonnement->statut === Abonnement::ACTIF && !$abonnement->server)
                    <p class="abonnement-note">Ton serveur est en cours de préparation. Tu recevras un e-mail dès qu’il sera prêt.</p>
                @endif

                @if($abonnement->paiements->isNotEmpty())
                    <details class="historique">
                        <summary>Historique des paiements ({{ $abonnement->paiements->count() }})</summary>
                        <table class="tableau">
                            <thead>
                                <tr><th>Date</th><th>Moyen</th><th>Statut</th><th>Montant</th></tr>
                            </thead>
                            <tbody>
                                @foreach($abonnement->paiements as $paiement)
                                    <tr>
                                        <td>{{ Format::date($paiement->paye_le ?? $paiement->created_at) }}</td>
                                        <td>{{ Abonnement::FOURNISSEURS[$paiement->fournisseur] ?? $paiement->fournisseur }}</td>
                                        <td>
                                            <span class="statut statut-{{ $paiement->statut === 'paye' ? 'vert' : 'rouge' }}">{{ $paiement->statut === 'paye' ? 'Payé' : 'Échoué' }}</span>
                                        </td>
                                        <td>{{ $paiement->montantTexte() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </details>
                @endif
            </article>
        @empty
            <div class="carte vide">
                @include('boutique.partials.icone', ['nom' => 'serveur'])
                <p>Tu n’as pas encore d’abonnement.</p>
                @if($r->bool('active'))
                    <a href="{{ route('boutique.catalogue') }}" class="bouton bouton-principal" style="margin-top: 22px">
                        Découvrir les offres
                        @include('boutique.partials.icone', ['nom' => 'fleche'])
                    </a>
                @endif
            </div>
        @endforelse
    </section>
@endsection
