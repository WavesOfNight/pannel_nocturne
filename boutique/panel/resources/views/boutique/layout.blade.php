@php
    $marque = $r->marque();
    $utilisateur = Auth::user();
    $boutiqueOuverte = $r->bool('active') || ($utilisateur && $utilisateur->root_admin);
    $page = $page ?? '';
@endphp
<!DOCTYPE html>
<html lang="fr" class="sans-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $titrePage = trim($__env->yieldContent('titre')); @endphp
    {{-- Les sections sont déjà échappées par Blade. --}}
    <title>{!! $titrePage !== '' ? $titrePage . ' — ' . e($marque) : e($marque . ' — ' . ($r->get('accueil:badge') ?: 'Hébergement de serveurs de jeu')) !!}</title>
    <meta name="description" content="@yield('description', \Illuminate\Support\Str::limit($r->get('accueil:sous_titre'), 155))">
    <meta property="og:title" content="@yield('titre', $marque)">
    <meta property="og:description" content="@yield('description', \Illuminate\Support\Str::limit($r->get('accueil:sous_titre'), 155))">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#090b1d">

    <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="/favicons/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="/favicons/favicon-16x16.png" sizes="16x16">
    <link rel="manifest" href="/favicons/manifest.json">
    <link rel="shortcut icon" href="/favicons/favicon.ico">

    <link rel="preload" href="/nocturne/boutique/ibm-plex-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/nocturne/boutique/boutique.css?v={{ @filemtime(public_path('nocturne/boutique/boutique.css')) ?: '1' }}">
    @stack('tete')
</head>
<body>
    @if($r->get('accueil:annonce') !== '')
        <div class="annonce">{{ $r->get('accueil:annonce') }}</div>
    @endif

    <header class="entete" id="entete">
        <div class="conteneur entete-interieur">
            <a href="{{ $utilisateur ? route('boutique.accueil') : url('/') }}" class="marque" aria-label="{{ $marque }} — accueil">
                <img src="/nocturne/logo.png" alt="" width="34" height="34" onerror="this.style.display='none'">
                <span>{{ $marque }}</span>
            </a>

            <button type="button" class="bouton-menu" id="bouton-menu" aria-expanded="false" aria-controls="entete" aria-label="Ouvrir le menu">
                @include('boutique.partials.icone', ['nom' => 'menu'])
            </button>

            <nav class="navigation" aria-label="Navigation principale">
                <a href="{{ $utilisateur ? route('boutique.accueil') : url('/') }}" @class(['actif' => $page === 'accueil'])>Accueil</a>
                @if($boutiqueOuverte)
                    <a href="{{ route('boutique.catalogue') }}" @class(['actif' => $page === 'boutique'])>Offres</a>
                @endif
                @if($page === 'accueil')
                    <a href="#fonctionnalites">Fonctionnalités</a>
                    @if(count($faq ?? []) > 0)
                        <a href="#faq">FAQ</a>
                    @endif
                @endif
                @if($r->get('discord') !== '')
                    <a href="{{ $r->get('discord') }}" target="_blank" rel="noopener">Discord</a>
                @endif
            </nav>

            <div class="entete-actions">
                @if($utilisateur)
                    <a href="{{ route('boutique.abonnements') }}" class="bouton bouton-discret">Mes abonnements</a>
                    <a href="{{ url('/') }}" class="bouton bouton-principal">
                        @include('boutique.partials.icone', ['nom' => 'serveur'])
                        Mon panel
                    </a>
                @else
                    <a href="/auth/login{{ $page === 'offre' || $page === 'boutique' ? '?suite=' . rawurlencode(request()->getRequestUri()) : '' }}" class="bouton bouton-discret">Connexion</a>
                    @if($r->bool('inscription'))
                        <a href="{{ route('boutique.inscription') }}{{ $page === 'offre' ? '?suite=' . rawurlencode(request()->getRequestUri()) : '' }}" class="bouton bouton-principal">Créer un compte</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main id="contenu">
        @php
            $messages = array_filter([
                'succes' => session('boutique:succes'),
                'erreur' => session('boutique:erreur'),
                'info' => session('boutique:info'),
            ]);
        @endphp
        @if($messages !== [] || (isset($errors) && $errors->any() && empty($erreursDansFormulaire)))
            <div class="conteneur">
                <div class="messages" role="status">
                    @foreach($messages as $type => $texte)
                        <div class="message message-{{ $type }}">
                            @include('boutique.partials.icone', ['nom' => $type === 'succes' ? 'cercle-check' : ($type === 'erreur' ? 'alerte' : 'info')])
                            <div>{{ $texte }}</div>
                        </div>
                    @endforeach
                    @if(isset($errors) && $errors->any() && empty($erreursDansFormulaire))
                        <div class="message message-erreur">
                            @include('boutique.partials.icone', ['nom' => 'alerte'])
                            <div>
                                Merci de corriger les points suivants :
                                <ul>
                                    @foreach($errors->all() as $erreur)
                                        <li>{{ $erreur }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @yield('contenu')
    </main>

    <footer class="pied">
        <div class="conteneur">
            <div class="pied-grille">
                <div>
                    <a href="{{ url('/') }}" class="marque">
                        <img src="/nocturne/logo.png" alt="" width="34" height="34" onerror="this.style.display='none'">
                        <span>{{ $marque }}</span>
                    </a>
                    <p>{{ \Illuminate\Support\Str::limit($r->get('accueil:sous_titre'), 140) }}</p>
                </div>
                <div>
                    <h4>Hébergement</h4>
                    <ul>
                        @if($boutiqueOuverte)
                            <li><a href="{{ route('boutique.catalogue') }}">Toutes les offres</a></li>
                        @endif
                        <li><a href="{{ $utilisateur ? route('boutique.accueil') : url('/') }}#fonctionnalites">Fonctionnalités</a></li>
                        @if($r->get('marque:url') !== '')
                            <li><a href="{{ $r->get('marque:url') }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($r->get('marque:url'), '/')) }}</a></li>
                        @endif
                    </ul>
                </div>
                <div>
                    <h4>Mon compte</h4>
                    <ul>
                        @if($utilisateur)
                            <li><a href="{{ url('/') }}">Mon panel</a></li>
                            <li><a href="{{ route('boutique.abonnements') }}">Mes abonnements</a></li>
                            <li><a href="{{ url('/account') }}">Paramètres du compte</a></li>
                        @else
                            <li><a href="/auth/login">Connexion</a></li>
                            @if($r->bool('inscription'))
                                <li><a href="{{ route('boutique.inscription') }}">Créer un compte</a></li>
                            @endif
                            <li><a href="/auth/password">Mot de passe oublié</a></li>
                        @endif
                    </ul>
                </div>
                <div>
                    <h4>Aide</h4>
                    <ul>
                        @if($r->get('discord') !== '')
                            <li><a href="{{ $r->get('discord') }}" target="_blank" rel="noopener">Discord</a></li>
                        @endif
                        @if($r->get('contact') !== '')
                            <li><a href="{{ filter_var($r->get('contact'), FILTER_VALIDATE_EMAIL) ? 'mailto:' . $r->get('contact') : $r->get('contact') }}">Nous contacter</a></li>
                        @endif
                        @if($r->get('cgv') !== '')
                            <li><a href="{{ $r->get('cgv') }}" target="_blank" rel="noopener">Conditions générales de vente</a></li>
                        @endif
                        <li><a href="{{ $utilisateur ? route('boutique.accueil') : url('/') }}#faq">Questions fréquentes</a></li>
                    </ul>
                </div>
            </div>
            <div class="pied-bas">
                <span>© {{ date('Y') }} {{ $marque }}. Tous droits réservés.</span>
                <span>Paiements sécurisés par Stripe et PayPal</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            document.documentElement.classList.remove('sans-js');

            var entete = document.getElementById('entete');
            var bouton = document.getElementById('bouton-menu');
            bouton.addEventListener('click', function () {
                var ouvert = entete.classList.toggle('ouvert');
                bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
            });

            var surDefilement = function () {
                entete.classList.toggle('defile', window.scrollY > 8);
            };
            window.addEventListener('scroll', surDefilement, { passive: true });
            surDefilement();

            var elements = document.querySelectorAll('.revele');
            if (!('IntersectionObserver' in window)) {
                elements.forEach(function (el) { el.classList.add('visible'); });
                return;
            }
            var observateur = new IntersectionObserver(function (entrees) {
                entrees.forEach(function (entree) {
                    if (entree.isIntersecting) {
                        entree.target.classList.add('visible');
                        observateur.unobserve(entree.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px' });
            elements.forEach(function (el) { observateur.observe(el); });
        })();
    </script>
    @stack('scripts')
</body>
</html>
