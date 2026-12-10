@extends('layouts.admin')

@php
    $texte = fn (string $cle) => old($cle, $r->get($cle));
    $case = fn (string $cle) => (bool) old($cle, $r->bool($cle));
@endphp

@section('title')
    Boutique — Réglages
@endsection

@section('content-header')
    <h1>Réglages de la boutique<small>Général, page d’accueil, Stripe et PayPal.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li class="active">Réglages</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'reglages'])

    <form method="POST" action="{{ route('admin.boutique.reglages.update') }}" autocomplete="off">
        @csrf
        @method('PATCH')

        <div class="row">
            {{-- Général --}}
            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-sliders"></i>&nbsp; Général</h3></div>
                    <div class="box-body">
                        @foreach(['active' => ['Boutique ouverte', 'Les visiteurs peuvent voir les offres et commander. Fermée, seuls les administrateurs la voient.'], 'inscription' => ['Inscriptions ouvertes', 'Tout le monde peut se créer un compte depuis /inscription.'], 'accueil' => ['Page d’accueil publique', 'Les visiteurs non connectés voient la page d’accueil sur « / » au lieu de la page de connexion.']] as $cle => [$libelle, $aide])
                            <div class="checkbox checkbox-primary">
                                <input type="hidden" name="{{ $cle }}" value="0">
                                <input type="checkbox" id="{{ $cle }}" name="{{ $cle }}" value="1" @checked($case($cle))>
                                <label for="{{ $cle }}"><strong>{{ $libelle }}</strong></label>
                                <p class="text-muted small" style="margin: 2px 0 10px">{{ $aide }}</p>
                            </div>
                        @endforeach
                        <div class="row">
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="marque:nom">Nom affiché</label>
                                <input type="text" id="marque:nom" name="marque:nom" class="form-control" maxlength="60" value="{{ $texte('marque:nom') }}" placeholder="{{ config('app.name') }}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="devise">Devise</label>
                                <select id="devise" name="devise" class="form-control">
                                    @foreach($devises as $code => $symbole)
                                        <option value="{{ $code }}" @selected(old('devise', $r->devise()) === $code)>{{ $code }} ({{ $symbole }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="marque:url">Site web <span class="field-optional"></span></label>
                                <input type="url" id="marque:url" name="marque:url" class="form-control" value="{{ $texte('marque:url') }}" placeholder="https://…">
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="contact">Contact <span class="field-optional"></span></label>
                                <input type="text" id="contact" name="contact" class="form-control" value="{{ $texte('contact') }}" placeholder="support@exemple.fr">
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="discord">Lien Discord <span class="field-optional"></span></label>
                                <input type="url" id="discord" name="discord" class="form-control" value="{{ $texte('discord') }}" placeholder="https://discord.gg/…">
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="cgv">Lien des CGV <span class="field-optional"></span></label>
                                <input type="url" id="cgv" name="cgv" class="form-control" value="{{ $texte('cgv') }}" placeholder="https://…">
                                <p class="text-muted small">Si renseigné, le client doit les accepter pour s’inscrire et commander.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="delai_suspension">Délai avant suspension</label>
                                <div class="input-group">
                                    <input type="number" id="delai_suspension" name="delai_suspension" class="form-control" min="0" max="720" value="{{ $texte('delai_suspension') }}">
                                    <span class="input-group-addon">heures</span>
                                </div>
                                <p class="text-muted small">Après la fin de la période payée, sans paiement.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="delai_suppression">Suppression après suspension</label>
                                <div class="input-group">
                                    <input type="number" id="delai_suppression" name="delai_suppression" class="form-control" min="0" max="365" value="{{ $texte('delai_suppression') }}">
                                    <span class="input-group-addon">jours</span>
                                </div>
                                <p class="text-muted small">0 = jamais (le serveur reste suspendu).</p>
                            </div>
                        </div>
                        <div class="callout callout-info no-margin">
                            Les e-mails (confirmation, renouvellement, échec de paiement…) partent avec la configuration e-mail du panel :
                            <a href="{{ route('admin.settings.mail') }}">Paramètres → E-mail</a>.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Page d'accueil --}}
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-home"></i>&nbsp; Page d’accueil</h3></div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="control-label" for="accueil:annonce">Bandeau d’annonce <span class="field-optional"></span></label>
                            <input type="text" id="accueil:annonce" name="accueil:annonce" class="form-control" maxlength="300" value="{{ $texte('accueil:annonce') }}" placeholder="Ex. : -20 % sur toutes les offres ce week-end !">
                            <p class="text-muted small">Affiché tout en haut de l’accueil et de la boutique. Vide = pas de bandeau.</p>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="accueil:badge">Petit titre</label>
                            <input type="text" id="accueil:badge" name="accueil:badge" class="form-control" maxlength="80" value="{{ $texte('accueil:badge') }}">
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="accueil:titre">Titre</label>
                            <input type="text" id="accueil:titre" name="accueil:titre" class="form-control" maxlength="160" value="{{ $texte('accueil:titre') }}">
                            <p class="text-muted small">Les deux derniers mots sont mis en couleur.</p>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="accueil:sous_titre">Texte d’introduction</label>
                            <textarea id="accueil:sous_titre" name="accueil:sous_titre" class="form-control" rows="3" maxlength="400">{{ $texte('accueil:sous_titre') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="accueil:atouts">Points forts</label>
                            <textarea id="accueil:atouts" name="accueil:atouts" class="form-control" rows="6" maxlength="4000" style="font-family: monospace; font-size: 12px">{{ $texte('accueil:atouts') }}</textarea>
                            <p class="text-muted small">Une ligne par point fort : <code>Titre | Texte</code></p>
                        </div>
                        <div class="form-group no-margin-bottom">
                            <label class="control-label" for="accueil:faq">Questions fréquentes</label>
                            <textarea id="accueil:faq" name="accueil:faq" class="form-control" rows="6" maxlength="8000" style="font-family: monospace; font-size: 12px">{{ $texte('accueil:faq') }}</textarea>
                            <p class="text-muted small">Une ligne par question : <code>Question | Réponse</code></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Stripe --}}
            <div class="col-md-6" id="stripe">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-cc-stripe"></i>&nbsp; Stripe (carte bancaire)</h3>
                        <div class="box-tools">
                            @if($r->get('stripe:secret') !== '')
                                <span class="label {{ str_contains($r->get('stripe:secret'), '_live_') ? 'label-success' : 'label-warning' }}">{{ str_contains($r->get('stripe:secret'), '_live_') ? 'Mode réel' : 'Mode test' }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="checkbox checkbox-primary" style="margin-top: 0">
                            <input type="hidden" name="stripe:actif" value="0">
                            <input type="checkbox" id="stripe:actif" name="stripe:actif" value="1" @checked($case('stripe:actif'))>
                            <label for="stripe:actif"><strong>Proposer le paiement par carte (Stripe)</strong></label>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="stripe:secret">Clé secrète</label>
                            <input type="password" id="stripe:secret" name="stripe:secret" class="form-control" autocomplete="new-password" placeholder="{{ $r->aSecret('stripe:secret') ? '•••••••• (enregistrée — laisse vide pour la garder)' : 'sk_test_… ou sk_live_…' }}">
                            <p class="text-muted small">Stripe → Développeurs → <a href="https://dashboard.stripe.com/apikeys" target="_blank" rel="noopener">Clés API</a>. Commence en mode test (<code>sk_test_</code>).
                                @if($r->aSecret('stripe:secret'))
                                    <label class="text-danger" style="font-weight: normal; margin-left: 6px"><input type="checkbox" name="effacer:stripe:secret" value="1"> effacer</label>
                                @endif
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="stripe:webhook">Secret de signature du webhook</label>
                            <input type="password" id="stripe:webhook" name="stripe:webhook" class="form-control" autocomplete="new-password" placeholder="{{ $r->aSecret('stripe:webhook') ? '•••••••• (enregistré — laisse vide pour le garder)' : 'whsec_…' }}">
                            @if($r->aSecret('stripe:webhook'))
                                <label class="text-danger small" style="font-weight: normal"><input type="checkbox" name="effacer:stripe:webhook" value="1"> effacer</label>
                            @endif
                        </div>
                        <div class="well well-sm small no-margin-bottom">
                            <strong>Webhook à créer</strong> dans Stripe → Développeurs → <a href="https://dashboard.stripe.com/webhooks" target="_blank" rel="noopener">Webhooks</a> → « Ajouter une destination » :
                            <div class="input-group input-group-sm" style="margin: 8px 0">
                                <input type="text" class="form-control" readonly value="{{ $webhookStripe }}" onclick="this.select()">
                                <span class="input-group-btn"><button type="button" class="btn btn-default" data-copier="{{ $webhookStripe }}"><i class="fa fa-copy"></i></button></span>
                            </div>
                            Évènements à cocher : @foreach($evenementsStripe as $evenement)<code>{{ $evenement }}</code>@if(!$loop->last) @endif @endforeach.
                            Copie ensuite le « secret de signature » (<code>whsec_…</code>) dans le champ ci-dessus.
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" form="tester-stripe" class="btn btn-sm btn-default" @disabled(!$r->aSecret('stripe:secret'))><i class="fa fa-plug"></i>&nbsp; Tester la clé enregistrée</button>
                    </div>
                </div>
            </div>

            {{-- PayPal --}}
            <div class="col-md-6" id="paypal">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-paypal"></i>&nbsp; PayPal</h3>
                        <div class="box-tools">
                            <span class="label {{ $r->get('paypal:mode') === 'live' ? 'label-success' : 'label-warning' }}">{{ $r->get('paypal:mode') === 'live' ? 'Mode réel' : 'Bac à sable' }}</span>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="checkbox checkbox-primary" style="margin-top: 0">
                            <input type="hidden" name="paypal:actif" value="0">
                            <input type="checkbox" id="paypal:actif" name="paypal:actif" value="1" @checked($case('paypal:actif'))>
                            <label for="paypal:actif"><strong>Proposer le paiement par PayPal</strong></label>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="paypal:mode">Mode</label>
                            <select id="paypal:mode" name="paypal:mode" class="form-control">
                                <option value="sandbox" @selected(old('paypal:mode', $r->get('paypal:mode')) !== 'live')>Bac à sable (sandbox) — pour tester</option>
                                <option value="live" @selected(old('paypal:mode', $r->get('paypal:mode')) === 'live')>Réel (live) — vrais paiements</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="paypal:client_id">Client ID</label>
                            <input type="text" id="paypal:client_id" name="paypal:client_id" class="form-control" value="{{ $texte('paypal:client_id') }}" spellcheck="false">
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="paypal:secret">Secret</label>
                            <input type="password" id="paypal:secret" name="paypal:secret" class="form-control" autocomplete="new-password" placeholder="{{ $r->aSecret('paypal:secret') ? '•••••••• (enregistré — laisse vide pour le garder)' : '' }}">
                            <p class="text-muted small"><a href="https://developer.paypal.com/dashboard/applications" target="_blank" rel="noopener">developer.paypal.com</a> → Apps &amp; Credentials → ton application (Sandbox ou Live).
                                @if($r->aSecret('paypal:secret'))
                                    <label class="text-danger" style="font-weight: normal; margin-left: 6px"><input type="checkbox" name="effacer:paypal:secret" value="1"> effacer</label>
                                @endif
                            </p>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="paypal:webhook_id">Identifiant du webhook (Webhook ID)</label>
                            <input type="text" id="paypal:webhook_id" name="paypal:webhook_id" class="form-control" value="{{ $texte('paypal:webhook_id') }}" spellcheck="false">
                        </div>
                        <div class="well well-sm small no-margin-bottom">
                            <strong>Webhook à ajouter</strong> dans ton application PayPal → « Add Webhook » :
                            <div class="input-group input-group-sm" style="margin: 8px 0">
                                <input type="text" class="form-control" readonly value="{{ $webhookPaypal }}" onclick="this.select()">
                                <span class="input-group-btn"><button type="button" class="btn btn-default" data-copier="{{ $webhookPaypal }}"><i class="fa fa-copy"></i></button></span>
                            </div>
                            Évènements à cocher : @foreach($evenementsPaypal as $evenement)<code>{{ $evenement }}</code>@if(!$loop->last) @endif @endforeach.
                            Copie ensuite son « Webhook ID » dans le champ ci-dessus.
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" form="tester-paypal" class="btn btn-sm btn-default" @disabled(!$r->aSecret('paypal:secret'))><i class="fa fa-plug"></i>&nbsp; Tester les identifiants enregistrés</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp; Enregistrer les réglages</button>
                        <span class="text-muted small" style="margin-left: 10px">Les clés secrètes sont chiffrées avec la clé de ton panel (APP_KEY).</span>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.boutique.reglages.tester', 'stripe') }}" id="tester-stripe">@csrf</form>
    <form method="POST" action="{{ route('admin.boutique.reglages.tester', 'paypal') }}" id="tester-paypal">@csrf</form>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('[data-copier]').on('click', function () {
            var bouton = $(this);
            var texte = bouton.data('copier');
            var fini = function () {
                bouton.html('<i class="fa fa-check"></i>');
                setTimeout(function () { bouton.html('<i class="fa fa-copy"></i>'); }, 1500);
            };
            if (navigator.clipboard) {
                navigator.clipboard.writeText(texte).then(fini);
            } else {
                bouton.closest('.input-group').find('input').select();
                document.execCommand('copy');
                fini();
            }
        });
    </script>
@endsection
