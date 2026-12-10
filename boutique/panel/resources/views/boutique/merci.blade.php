@extends('boutique.layout')

@php
    $page = 'merci';
    $pret = $abonnement->server !== null;
    $enAttente = $abonnement->statut === \Pterodactyl\Boutique\Models\Abonnement::EN_ATTENTE;
    $enPreparation = !$pret && !$enAttente;
    // Rafraîchissement automatique tant que le paiement n'est pas confirmé (10 minutes au plus).
    $actualiser = $enAttente && $abonnement->created_at !== null && $abonnement->created_at->gt(now()->subMinutes(10));
@endphp

@section('titre', $pret ? 'Ton serveur est prêt' : 'Merci pour ta commande')

@if($actualiser)
    @push('tete')
        <meta http-equiv="refresh" content="5">
    @endpush
@endif

@section('contenu')
    <section class="conteneur">
        <div class="merci">
            @if($pret)
                <div class="merci-icone">@include('boutique.partials.icone', ['nom' => 'cercle-check'])</div>
                <h1>Ton serveur est <span class="degrade">prêt</span> !</h1>
                <p>Merci pour ta commande. « {{ $abonnement->nom_serveur }} » a été créé et son installation se termine : il sera jouable d’ici quelques minutes.</p>
            @elseif($enAttente)
                <div class="merci-icone attente">@include('boutique.partials.icone', ['nom' => 'chargement'])</div>
                <h1>Paiement en cours de validation…</h1>
                <p>Nous attendons la confirmation de {{ $abonnement->nomFournisseur() }}. Cela prend en général quelques secondes{{ $actualiser ? ' : cette page se met à jour toute seule' : '' }}.</p>
            @else
                <div class="merci-icone">@include('boutique.partials.icone', ['nom' => 'cercle-check'])</div>
                <h1>Paiement reçu, merci !</h1>
                <p>Ton serveur est en cours de préparation. Tu recevras un e-mail dès qu’il sera prêt.</p>
            @endif

            <div class="carte carte-corps">
                <dl class="liste-details">
                    <div><dt>Offre</dt><dd>{{ $abonnement->offre_nom }}</dd></div>
                    <div><dt>Jeu</dt><dd>{{ $abonnement->egg?->name ?? '—' }}</dd></div>
                    <div><dt>Serveur</dt><dd>{{ $abonnement->nom_serveur }}</dd></div>
                    <div><dt>Prix</dt><dd>{{ $abonnement->prixTexte() }} / {{ $abonnement->periodeTexte() }}</dd></div>
                    <div><dt>Paiement</dt><dd>{{ $abonnement->nomFournisseur() }}</dd></div>
                    @if($abonnement->fin_periode)
                        <div><dt>Prochain renouvellement</dt><dd>{{ \Pterodactyl\Boutique\Format::date($abonnement->fin_periode) }}</dd></div>
                    @endif
                </dl>
            </div>

            <div class="heros-actions">
                @if($pret)
                    <a href="{{ url('/server/' . $abonnement->server->uuidShort) }}" class="bouton bouton-principal bouton-grand">
                        @include('boutique.partials.icone', ['nom' => 'console'])
                        Ouvrir mon serveur
                    </a>
                @else
                    <a href="{{ url()->current() }}" class="bouton bouton-principal bouton-grand">Actualiser</a>
                @endif
                <a href="{{ route('boutique.abonnements') }}" class="bouton bouton-secondaire bouton-grand">Mes abonnements</a>
            </div>
        </div>
    </section>
@endsection
