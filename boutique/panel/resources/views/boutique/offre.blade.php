@extends('boutique.layout')

@php
    $page = 'offre';
    $erreursDansFormulaire = true;
    $utilisateur = Auth::user();
    $jeuParDefaut = (int) old('egg', $jeuChoisi ?: ($jeux->count() === 1 ? $jeux->first()->id : 0));
    $paiementParDefaut = old('fournisseur', count($passerelles) === 1 ? array_key_first($passerelles) : '');
    $nomParDefaut = old('nom', $utilisateur ? 'Serveur de ' . $utilisateur->username : '');
    $cgv = $r->get('cgv');
@endphp

@section('titre', $offre->nom)
@section('description', $offre->description ?: 'Offre ' . $offre->nom . ' : ' . $offre->prixTexte() . ' par ' . $offre->periodeTexte() . ', sans engagement.')

@section('contenu')
    <section class="page-entete" style="padding-bottom: 28px">
        <div class="conteneur">
            <nav class="fil" aria-label="Fil d’Ariane">
                <a href="{{ route('boutique.catalogue') }}">Offres</a>
                <span>/</span>
                <span>{{ $offre->nom }}</span>
            </nav>
            <h1>{{ $offre->nom }}</h1>
            @if($offre->description)
                <p>{{ $offre->description }}</p>
            @endif
        </div>
    </section>

    <div class="conteneur grille-commande">
        <div>
            @if(session('boutique:erreur') === null && $errors->any())
                <div class="messages" style="margin: 0 0 18px">
                    <div class="message message-erreur">
                        @include('boutique.partials.icone', ['nom' => 'alerte'])
                        <div>Merci de vérifier le formulaire ci-dessous.</div>
                    </div>
                </div>
            @endif

            @if(!$disponible)
                <div class="messages" style="margin: 0 0 18px">
                    <div class="message message-erreur">
                        @include('boutique.partials.icone', ['nom' => 'alerte'])
                        <div>Cette offre est complète pour le moment : de nouvelles places seront bientôt disponibles.</div>
                    </div>
                </div>
            @endif

            @guest
                <div class="carte carte-corps">
                    <div class="bloc-titre"><span>@include('boutique.partials.icone', ['nom' => 'utilisateur'])</span><h2>Connecte-toi pour commander</h2></div>
                    <p style="color: var(--texte-2)">Ton serveur sera rattaché à ton compte : c’est depuis le panel que tu le géreras ensuite.</p>
                    <div class="heros-actions" style="margin-top: 22px">
                        @if($r->bool('inscription'))
                            <a href="{{ route('boutique.inscription', ['suite' => request()->getRequestUri()]) }}" class="bouton bouton-principal">Créer un compte</a>
                        @endif
                        <a href="/auth/login?suite={{ rawurlencode(request()->getRequestUri()) }}" class="bouton bouton-secondaire">J’ai déjà un compte</a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('boutique.commander', $offre->slug) }}" class="etapes-commande" id="commande">
                    @csrf

                    <div class="carte carte-corps">
                        <div class="bloc-titre"><span>1</span><h2>Choisis ton jeu</h2></div>
                        @if($jeux->isEmpty())
                            <p style="color: var(--texte-2)">Aucun jeu n’est encore associé à cette offre.</p>
                        @else
                            <div class="choix" role="radiogroup" aria-label="Jeu">
                                @foreach($jeux as $egg)
                                    <input type="radio" name="egg" id="egg-{{ $egg->id }}" value="{{ $egg->id }}" @checked($jeuParDefaut === $egg->id) required>
                                    <label for="egg-{{ $egg->id }}">
                                        <span class="choix-icone">@include('boutique.partials.icone', ['nom' => 'jeu'])</span>
                                        <span>
                                            <strong>{{ $egg->name }}</strong>
                                            <small>{{ $egg->nest?->name }}</small>
                                        </span>
                                        <span class="choix-coche"></span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('egg')<p class="erreur-texte" style="margin-top: 10px">{{ $message }}</p>@enderror
                    </div>

                    <div class="carte carte-corps">
                        <div class="bloc-titre"><span>2</span><h2>Ton serveur</h2></div>
                        <div class="champ @error('nom') invalide @enderror">
                            <label for="nom">Nom du serveur</label>
                            <input type="text" id="nom" name="nom" maxlength="60" required value="{{ $nomParDefaut }}" placeholder="Mon serveur">
                            <span class="aide">Tu pourras le changer plus tard depuis le panel.</span>
                            @error('nom')<span class="erreur">{{ $message }}</span>@enderror
                        </div>
                        @if($emplacements->count() > 1)
                            <div class="champ @error('emplacement') invalide @enderror">
                                <label for="emplacement">Emplacement</label>
                                <select id="emplacement" name="emplacement">
                                    <option value="">Automatique (le plus disponible)</option>
                                    @foreach($emplacements as $emplacement)
                                        <option value="{{ $emplacement->id }}" @selected((string) old('emplacement') === (string) $emplacement->id)>{{ $emplacement->long ?: $emplacement->short }}</option>
                                    @endforeach
                                </select>
                                @error('emplacement')<span class="erreur">{{ $message }}</span>@enderror
                            </div>
                        @endif
                    </div>

                    <div class="carte carte-corps">
                        <div class="bloc-titre"><span>3</span><h2>Paiement</h2></div>
                        @if(count($passerelles) === 0)
                            <p style="color: var(--texte-2)">Le paiement en ligne n’est pas encore disponible. Reviens un peu plus tard !</p>
                        @else
                            <div class="choix choix-large" role="radiogroup" aria-label="Moyen de paiement">
                                @foreach($passerelles as $code => $passerelle)
                                    <input type="radio" name="fournisseur" id="paiement-{{ $code }}" value="{{ $code }}" @checked($paiementParDefaut === $code) required>
                                    <label for="paiement-{{ $code }}">
                                        <span class="choix-icone">@include('boutique.partials.icone', ['nom' => $code === 'paypal' ? 'paypal' : 'carte'])</span>
                                        <span>
                                            <strong>{{ $passerelle->libelle() }}</strong>
                                            <small>{{ $code === 'paypal' ? 'Avec ton compte PayPal' : 'Visa, Mastercard, CB… via Stripe' }}</small>
                                        </span>
                                        <span class="choix-coche"></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('fournisseur')<p class="erreur-texte" style="margin-top: 10px">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </form>
            @endguest
        </div>

        <aside class="carte carte-corps recapitulatif">
            <div class="prix" style="margin-top: 0">
                <strong>{{ $offre->prixTexte() }}</strong>
                <span>/ {{ $offre->periodeTexte() }}</span>
            </div>
            <p class="prix-note">Renouvellement automatique · sans engagement</p>

            <dl class="liste-details" style="margin-top: 20px">
                <div><dt>Mémoire</dt><dd>{{ \Pterodactyl\Boutique\Format::taille($offre->memoire) }}</dd></div>
                <div><dt>Processeur</dt><dd>{{ \Pterodactyl\Boutique\Format::cpu($offre->cpu) }}</dd></div>
                <div><dt>Stockage</dt><dd>{{ \Pterodactyl\Boutique\Format::taille($offre->disque) }}</dd></div>
                <div><dt>Bases de données</dt><dd>{{ $offre->bases_de_donnees ?: '—' }}</dd></div>
                <div><dt>Sauvegardes</dt><dd>{{ $offre->sauvegardes ?: '—' }}</dd></div>
                <div><dt>Ports réseau</dt><dd>1{{ $offre->ports > 0 ? ' + ' . $offre->ports : '' }}</dd></div>
            </dl>

            @if(count($offre->listeAtouts()) > 0)
                <ul class="liste-atouts">
                    @foreach($offre->listeAtouts() as $atout)
                        <li>@include('boutique.partials.icone', ['nom' => 'check']) {{ $atout }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="total">
                <span style="color: var(--texte-2)">À payer aujourd’hui</span>
                <strong>{{ $offre->prixTexte() }}</strong>
            </div>

            @auth
                <div class="formulaire-pied">
                    @if($cgv !== '')
                        <label class="case">
                            <input type="checkbox" name="cgv" value="1" form="commande" required @checked(old('cgv'))>
                            <span>J’accepte les <a href="{{ $cgv }}" target="_blank" rel="noopener">conditions générales de vente</a>.</span>
                        </label>
                        @error('cgv')<p class="erreur-texte">{{ $message }}</p>@enderror
                    @endif
                    <button type="submit" form="commande" class="bouton bouton-principal bouton-grand bouton-bloc" @disabled(!$disponible || count($passerelles) === 0 || $jeux->isEmpty())>
                        @include('boutique.partials.icone', ['nom' => 'cadenas'])
                        Payer {{ $offre->prixTexte() }}
                    </button>
                    <p class="securite">@include('boutique.partials.icone', ['nom' => 'bouclier']) Paiement sécurisé : tu es redirigé vers {{ count($passerelles) === 1 ? (array_key_first($passerelles) === 'paypal' ? 'PayPal' : 'Stripe') : 'Stripe ou PayPal' }}.</p>
                </div>
            @endauth
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var formulaire = document.getElementById('commande');
            if (!formulaire) {
                return;
            }
            formulaire.addEventListener('submit', function () {
                var bouton = document.querySelector('button[form="commande"]');
                if (bouton) {
                    setTimeout(function () {
                        bouton.disabled = true;
                        bouton.textContent = 'Redirection vers le paiement…';
                    }, 0);
                }
            });
        })();
    </script>
@endpush
