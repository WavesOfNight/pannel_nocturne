@extends('boutique.layout')

@php $page = 'boutique'; @endphp

@section('titre', 'Offres')
@section('description', 'Toutes nos offres d’hébergement de serveurs de jeu : ressources garanties, installation automatique, sans engagement.')

@section('contenu')
    <section class="page-entete">
        <div class="conteneur">
            <span class="surtitre">Boutique</span>
            <h1>Nos offres d’hébergement</h1>
            <p>Choisis ton offre puis ton jeu : ton serveur est créé et installé automatiquement dès le paiement validé.</p>
        </div>
    </section>

    <section class="conteneur" style="padding-bottom: 96px">
        @if(!$r->bool('active'))
            <div class="messages" style="margin: 0 0 24px">
                <div class="message message-info">
                    @include('boutique.partials.icone', ['nom' => 'info'])
                    <div>La boutique est fermée aux visiteurs : tu la vois parce que tu es administrateur.</div>
                </div>
            </div>
        @endif

        @if($jeux->count() > 1)
            <nav class="filtres" aria-label="Filtrer par jeu">
                <a href="{{ route('boutique.catalogue') }}" @class(['jeu', 'actif' => $filtre === 0])>Tous les jeux</a>
                @foreach($jeux as $id => $nom)
                    <a href="{{ route('boutique.catalogue', ['jeu' => $id]) }}" @class(['jeu', 'actif' => $filtre === (int) $id])>{{ $nom }}</a>
                @endforeach
            </nav>
        @endif

        @if($offres->isEmpty())
            <div class="carte vide">
                @include('boutique.partials.icone', ['nom' => 'panier'])
                <p>{{ $filtre > 0 ? 'Aucune offre pour ce jeu pour le moment.' : 'Aucune offre n’est disponible pour le moment. Reviens bientôt !' }}</p>
            </div>
        @else
            <div class="grille-offres">
                @foreach($offres as $offre)
                    @include('boutique.partials.carte-offre', ['offre' => $offre, 'complet' => $complet[$offre->id] ?? false])
                @endforeach
            </div>
        @endif

        <div class="grille-atouts" style="margin-top: 56px">
            <div class="carte atout revele">
                <div class="atout-icone">@include('boutique.partials.icone', ['nom' => 'eclair'])</div>
                <h3>Livraison immédiate</h3>
                <p>Création et installation automatiques dès la validation du paiement.</p>
            </div>
            <div class="carte atout revele">
                <div class="atout-icone">@include('boutique.partials.icone', ['nom' => 'carte'])</div>
                <h3>Paiement sécurisé</h3>
                <p>Carte bancaire avec Stripe ou PayPal. Nous ne voyons jamais tes données bancaires.</p>
            </div>
            <div class="carte atout revele">
                <div class="atout-icone">@include('boutique.partials.icone', ['nom' => 'horloge'])</div>
                <h3>Sans engagement</h3>
                <p>Résilie en un clic : ton serveur reste actif jusqu’à la fin de la période payée.</p>
            </div>
        </div>
    </section>
@endsection
