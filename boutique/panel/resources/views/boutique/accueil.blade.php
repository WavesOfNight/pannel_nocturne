@extends('boutique.layout')

@php
    $page = 'accueil';
    $icones = ['eclair', 'console', 'coeur', 'bouclier', 'cpu', 'jeu', 'sauvegarde', 'globe', 'horloge'];
    $titre = $r->get('accueil:titre');
    // Le dernier mot du titre est mis en valeur par un dégradé.
    $mots = preg_split('/\s+/u', trim($titre)) ?: [];
    $finTitre = count($mots) > 2 ? implode(' ', array_splice($mots, -2)) : '';
    $debutTitre = implode(' ', $mots);
    $boutiqueOuverte = $r->bool('active');
@endphp

@section('contenu')
    {{-- Héros --}}
    <section class="heros">
        <div class="conteneur heros-grille">
            <div>
                <span class="pastille"><span class="pastille-point"></span>{{ $r->get('accueil:badge') ?: 'Hébergement de serveurs de jeu' }}</span>
                <h1>{{ $debutTitre }} @if($finTitre !== '')<span class="degrade">{{ $finTitre }}</span>@endif</h1>
                <p class="heros-texte">{{ $r->get('accueil:sous_titre') }}</p>

                <div class="heros-actions">
                    @if($boutiqueOuverte && $nombreOffres > 0)
                        <a href="{{ route('boutique.catalogue') }}" class="bouton bouton-principal bouton-grand">
                            Voir les offres
                            @include('boutique.partials.icone', ['nom' => 'fleche'])
                        </a>
                    @endif
                    @auth
                        <a href="{{ url('/') }}" class="bouton bouton-secondaire bouton-grand">Ouvrir mon panel</a>
                    @else
                        @if($r->bool('inscription'))
                            <a href="{{ route('boutique.inscription') }}" class="bouton bouton-secondaire bouton-grand">Créer un compte gratuit</a>
                        @else
                            <a href="/auth/login" class="bouton bouton-secondaire bouton-grand">Connexion</a>
                        @endif
                    @endauth
                </div>

                <div class="heros-chiffres">
                    @if($prixMin !== null)
                        <div class="chiffre">
                            <strong>{{ \Pterodactyl\Boutique\Format::prix((int) $prixMin, $r->devise()) }}</strong>
                            <span>par mois, à partir de</span>
                        </div>
                    @endif
                    @if($jeux->count() > 0)
                        <div class="chiffre">
                            <strong>{{ $jeux->count() }}</strong>
                            <span>jeu{{ $jeux->count() > 1 ? 'x' : '' }} disponible{{ $jeux->count() > 1 ? 's' : '' }}</span>
                        </div>
                    @endif
                    <div class="chiffre">
                        <strong>&lt; 5 min</strong>
                        <span>pour être en ligne</span>
                    </div>
                    <div class="chiffre">
                        <strong>24 h/24</strong>
                        <span>serveur toujours actif</span>
                    </div>
                </div>
            </div>

            <div class="maquette" aria-hidden="true">
                <div class="fenetre">
                    <div class="fenetre-barre"><i></i><i></i><i></i><span>panel · {{ $r->marque() }}</span></div>
                    <div class="fenetre-corps">
                        <div class="serveur-entete">
                            <div class="serveur-icone">@include('boutique.partials.icone', ['nom' => 'jeu'])</div>
                            <div>
                                <strong>{{ $jeux->first() ?? 'Minecraft' }} · Survie</strong>
                                <small>play.{{ \Illuminate\Support\Str::slug($r->marque()) ?: 'serveur' }}.fr:25565</small>
                            </div>
                            <span class="etat">En ligne</span>
                        </div>
                        <div class="jauges">
                            <div class="jauge">
                                <small>Processeur</small>
                                <strong>38 %</strong>
                                <div class="jauge-barre"><span></span></div>
                            </div>
                            <div class="jauge">
                                <small>Mémoire</small>
                                <strong>2,6 / 4 Go</strong>
                                <div class="jauge-barre"><span></span></div>
                            </div>
                            <div class="jauge">
                                <small>Joueurs</small>
                                <strong>12 / 40</strong>
                                <div class="jauge-barre"><span></span></div>
                            </div>
                        </div>
                        <div class="console">
                            <div><b>[Serveur]</b> Démarrage terminé en 4,2 s</div>
                            <div><em>[Info]</em> Sauvegarde automatique effectuée</div>
                            <div><em>[Info]</em> Alex a rejoint la partie</div>
                            <div>&gt; <span class="curseur"></span></div>
                        </div>
                    </div>
                </div>
                <div class="badge-flottant badge-1">
                    @include('boutique.partials.icone', ['nom' => 'cercle-check'])
                    <div><strong>Serveur installé</strong><small>automatiquement, en 2 min</small></div>
                </div>
                <div class="badge-flottant badge-2">
                    @include('boutique.partials.icone', ['nom' => 'bouclier'])
                    <div><strong>Protégé</strong><small>sauvegardes incluses</small></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Jeux disponibles --}}
    @if($jeux->count() > 0)
        <section class="jeux">
            <div class="conteneur">
                <p>Jeux disponibles en un clic</p>
                <div class="jeux-liste">
                    @foreach($jeux->take(24) as $jeu)
                        <span class="jeu">@include('boutique.partials.icone', ['nom' => 'jeu']){{ $jeu }}</span>
                    @endforeach
                    @if($jeux->count() > 24)
                        <span class="jeu">+ {{ $jeux->count() - 24 }} autres</span>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Fonctionnalités --}}
    @if(count($atouts) > 0)
        <section class="section" id="fonctionnalites">
            <div class="conteneur">
                <div class="section-titre revele">
                    <span class="surtitre">Pourquoi nous choisir</span>
                    <h2>Tout ce qu’il faut pour jouer, <span class="degrade">rien de superflu</span></h2>
                    <p>Un hébergement pensé pour les joueurs : rapide à lancer, simple à gérer, et sans mauvaise surprise.</p>
                </div>
                <div class="grille-atouts">
                    @foreach($atouts as $i => $atout)
                        <div class="carte atout revele" style="transition-delay: {{ ($i % 3) * 80 }}ms">
                            <div class="atout-icone">@include('boutique.partials.icone', ['nom' => $icones[$i % count($icones)]])</div>
                            <h3>{{ $atout['titre'] }}</h3>
                            @if($atout['texte'] !== '')
                                <p>{{ $atout['texte'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Offres --}}
    @if($boutiqueOuverte && $vedettes->count() > 0)
        <section class="section" id="offres" style="padding-top: 24px">
            <div class="conteneur">
                <div class="section-titre revele">
                    <span class="surtitre">Nos offres</span>
                    <h2>Choisis la puissance <span class="degrade">qu’il te faut</span></h2>
                    <p>Des ressources réservées à ton serveur, un prix clair, et tu changes d’avis quand tu veux.</p>
                </div>
                <div class="grille-offres">
                    @foreach($vedettes as $offre)
                        @include('boutique.partials.carte-offre', ['offre' => $offre])
                    @endforeach
                </div>
                @if($nombreOffres > $vedettes->count())
                    <div style="margin-top: 32px; text-align: center">
                        <a href="{{ route('boutique.catalogue') }}" class="bouton bouton-secondaire">
                            Voir les {{ $nombreOffres }} offres
                            @include('boutique.partials.icone', ['nom' => 'fleche'])
                        </a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Comment ça marche --}}
    <section class="section" style="padding-top: 24px">
        <div class="conteneur">
            <div class="section-titre revele">
                <span class="surtitre">Comment ça marche</span>
                <h2>En ligne en <span class="degrade">trois étapes</span></h2>
            </div>
            <div class="etapes">
                <div class="carte etape revele">
                    <h3>Choisis ton offre</h3>
                    <p>Sélectionne les ressources adaptées à ton jeu et au nombre de joueurs, puis le jeu à installer.</p>
                </div>
                <div class="carte etape revele" style="transition-delay: 80ms">
                    <h3>Paye en toute sécurité</h3>
                    <p>Par carte bancaire avec Stripe ou avec ton compte PayPal. L’abonnement se renouvelle tout seul.</p>
                </div>
                <div class="carte etape revele" style="transition-delay: 160ms">
                    <h3>Joue !</h3>
                    <p>Ton serveur est créé et installé automatiquement. Tu le gères depuis le panel : console, fichiers, sauvegardes.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    @if(count($faq) > 0)
        <section class="section" id="faq" style="padding-top: 24px">
            <div class="conteneur">
                <div class="section-titre revele">
                    <span class="surtitre">Questions fréquentes</span>
                    <h2>Tu te poses une question ?</h2>
                </div>
                <div class="faq">
                    @foreach($faq as $question)
                        <details class="revele">
                            <summary>{{ $question['titre'] }} @include('boutique.partials.icone', ['nom' => 'plus'])</summary>
                            <p>{{ $question['texte'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Appel à l'action --}}
    <section class="section-serree">
        <div class="conteneur">
            <div class="carte appel revele">
                <h2>Prêt à lancer ton serveur ?</h2>
                <p>Rejoins {{ $r->marque() }} : ton serveur est en ligne en quelques minutes, sans engagement.</p>
                <div class="heros-actions">
                    @if($boutiqueOuverte && $nombreOffres > 0)
                        <a href="{{ route('boutique.catalogue') }}" class="bouton bouton-principal bouton-grand">
                            Commander mon serveur
                            @include('boutique.partials.icone', ['nom' => 'fleche'])
                        </a>
                    @endif
                    @if($r->get('discord') !== '')
                        <a href="{{ $r->get('discord') }}" class="bouton bouton-secondaire bouton-grand" target="_blank" rel="noopener">
                            @include('boutique.partials.icone', ['nom' => 'discord'])
                            Rejoindre le Discord
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
