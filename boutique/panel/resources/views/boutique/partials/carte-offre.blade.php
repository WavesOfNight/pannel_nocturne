{{-- Carte d'une offre. Variables : $offre, $complet (bool, facultatif). --}}
@php
    $complet = $complet ?? false;
    $nombreJeux = count($offre->eggs ?? []);
@endphp
<article @class(['carte', 'offre', 'revele', 'offre-vedette' => $offre->mise_en_avant])>
    @if($offre->mise_en_avant)
        <span class="ruban">Populaire</span>
    @endif

    <h3>
        {{ $offre->nom }}
        @if($complet)
            <span class="complet">Complet</span>
        @endif
    </h3>
    <p class="offre-description">{{ $offre->description ?: 'Serveur de jeu avec ressources garanties.' }}</p>

    <div class="prix">
        <strong>{{ $offre->prixTexte() }}</strong>
        <span>/ {{ $offre->periodeTexte() }}</span>
    </div>
    <p class="prix-note">Sans engagement · résiliable à tout moment</p>

    <ul class="caracteristiques">
        @foreach($offre->caracteristiques() as $carac)
            <li>@include('boutique.partials.icone', ['nom' => $carac['icone']]) {{ $carac['texte'] }}</li>
        @endforeach
        @foreach($offre->listeAtouts() as $atout)
            <li class="supplement">@include('boutique.partials.icone', ['nom' => 'check']) {{ $atout }}</li>
        @endforeach
    </ul>

    <div class="offre-pied">
        <a href="{{ route('boutique.offre', $offre->slug) }}" @class(['bouton', 'bouton-bloc', 'bouton-principal' => $offre->mise_en_avant, 'bouton-secondaire' => !$offre->mise_en_avant])>
            {{ $complet ? 'Voir l’offre' : 'Choisir cette offre' }}
            @include('boutique.partials.icone', ['nom' => 'fleche'])
        </a>
        <p class="offre-jeux">{{ $nombreJeux }} jeu{{ $nombreJeux > 1 ? 'x' : '' }} disponible{{ $nombreJeux > 1 ? 's' : '' }}</p>
    </div>
</article>
