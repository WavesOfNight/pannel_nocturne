@extends('boutique.layout')

@php
    $page = 'inscription';
    $erreursDansFormulaire = true;
    $cgv = $r->get('cgv');
@endphp

@section('titre', 'Créer un compte')

@if($captcha)
    @push('tete')
        <script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>
    @endpush
@endif

@section('contenu')
    <section class="conteneur page-auth">
        <div class="auth-argument">
            <span class="surtitre">Bienvenue</span>
            <h1>Crée ton compte <span class="degrade">en une minute</span></h1>
            <p>Un seul compte pour commander tes serveurs et les gérer depuis le panel {{ $r->marque() }}.</p>
            <ul class="liste-atouts" style="margin-top: 28px">
                <li>@include('boutique.partials.icone', ['nom' => 'check']) Ton serveur installé automatiquement après le paiement</li>
                <li>@include('boutique.partials.icone', ['nom' => 'check']) Console en direct, fichiers, SFTP, sauvegardes et tâches planifiées</li>
                <li>@include('boutique.partials.icone', ['nom' => 'check']) Sans engagement : tu résilies quand tu veux</li>
                <li>@include('boutique.partials.icone', ['nom' => 'check']) Créer un compte est gratuit</li>
            </ul>
        </div>

        <div class="carte auth-carte">
            <h2>Créer un compte</h2>
            <p>Déjà inscrit ? <a href="/auth/login{{ $suite !== '' ? '?suite=' . rawurlencode($suite) : '' }}">Connecte-toi</a>.</p>

            @if($errors->has('captcha'))
                <div class="message message-erreur" style="margin-bottom: 18px">
                    @include('boutique.partials.icone', ['nom' => 'alerte'])
                    <div>{{ $errors->first('captcha') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('boutique.inscription.envoyer') }}" id="inscription" novalidate>
                @csrf
                <input type="hidden" name="suite" value="{{ $suite }}">

                <div class="deux-colonnes">
                    <div class="champ @error('name_first') invalide @enderror">
                        <label for="name_first">Prénom</label>
                        <input type="text" id="name_first" name="name_first" value="{{ old('name_first') }}" autocomplete="given-name" required maxlength="191">
                        @error('name_first')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                    <div class="champ @error('name_last') invalide @enderror">
                        <label for="name_last">Nom</label>
                        <input type="text" id="name_last" name="name_last" value="{{ old('name_last') }}" autocomplete="family-name" required maxlength="191">
                        @error('name_last')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="champ @error('username') invalide @enderror" style="margin-top: 16px">
                    <label for="username">Nom d’utilisateur</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required minlength="3" maxlength="40" pattern="[a-zA-Z0-9][a-zA-Z0-9_.\-]+[a-zA-Z0-9]" autocapitalize="none" spellcheck="false">
                    <span class="aide">Lettres, chiffres, points, tirets et « _ ». Sert à te connecter, au panel comme en SFTP.</span>
                    @error('username')<span class="erreur">{{ $message }}</span>@enderror
                </div>

                <div class="champ @error('email') invalide @enderror">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="191">
                    @error('email')<span class="erreur">{{ $message }}</span>@enderror
                </div>

                <div class="deux-colonnes" style="margin-top: 16px">
                    <div class="champ @error('password') invalide @enderror">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" autocomplete="new-password" required minlength="8">
                        @error('password')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                    <div class="champ">
                        <label for="password_confirmation">Confirmation</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required minlength="8">
                    </div>
                </div>
                <p class="aide" style="margin-top: 8px; color: var(--texte-3); font-size: 13px">8 caractères minimum.</p>

                <div class="formulaire-pied">
                    @if($cgv !== '')
                        <label class="case">
                            <input type="checkbox" name="cgv" value="1" required @checked(old('cgv'))>
                            <span>J’accepte les <a href="{{ $cgv }}" target="_blank" rel="noopener">conditions générales de vente</a>.</span>
                        </label>
                        @error('cgv')<p class="erreur-texte">{{ $message }}</p>@enderror
                    @endif

                    @if($captcha)
                        <div class="g-recaptcha" data-sitekey="{{ $captcha }}" data-size="invisible" data-callback="inscriptionValidee"></div>
                    @endif

                    <button type="submit" class="bouton bouton-principal bouton-grand bouton-bloc" id="bouton-inscription">
                        Créer mon compte
                        @include('boutique.partials.icone', ['nom' => 'fleche'])
                    </button>
                    @if($captcha)
                        <p class="securite">Protégé par reCAPTCHA : <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">confidentialité</a> · <a href="https://policies.google.com/terms" target="_blank" rel="noopener">conditions</a></p>
                    @endif
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var formulaire = document.getElementById('inscription');
            var bouton = document.getElementById('bouton-inscription');
            var captcha = {{ $captcha ? 'true' : 'false' }};

            window.inscriptionValidee = function () {
                bouton.disabled = true;
                formulaire.submit();
            };

            formulaire.addEventListener('submit', function (evenement) {
                if (!formulaire.reportValidity()) {
                    evenement.preventDefault();
                    return;
                }
                var mdp = document.getElementById('password');
                var confirmation = document.getElementById('password_confirmation');
                if (mdp.value !== confirmation.value) {
                    evenement.preventDefault();
                    confirmation.setCustomValidity('Les deux mots de passe ne correspondent pas.');
                    confirmation.reportValidity();
                    return;
                }
                if (captcha && window.grecaptcha) {
                    evenement.preventDefault();
                    window.grecaptcha.execute();
                    return;
                }
                bouton.disabled = true;
            });

            document.getElementById('password_confirmation').addEventListener('input', function () {
                this.setCustomValidity('');
            });
        })();
    </script>
@endpush
