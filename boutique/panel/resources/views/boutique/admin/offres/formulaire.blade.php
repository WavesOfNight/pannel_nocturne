@extends('layouts.admin')

@php
    $nouvelle = !$offre->exists;
    $eggsChoisis = array_map('intval', old('eggs', $offre->eggs ?? []));
    $emplacementsChoisis = array_map('intval', old('emplacements', $offre->emplacements ?? []));
    $valeur = fn (string $champ, $defaut = '') => old($champ, $offre->{$champ} ?? $defaut);
    $prix = old('prix', $offre->prix !== null ? number_format($offre->prix / 100, 2, ',', '') : '');
@endphp

@section('title')
    Boutique — {{ $nouvelle ? 'Nouvelle offre' : $offre->nom }}
@endsection

@section('content-header')
    <h1>{{ $nouvelle ? 'Nouvelle offre' : $offre->nom }}<small>{{ $nouvelle ? 'Ressources, jeux et prix.' : 'Modifier l’offre.' }}</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li><a href="{{ route('admin.boutique.offres') }}">Offres</a></li>
        <li class="active">{{ $nouvelle ? 'Nouvelle' : $offre->nom }}</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'offres'])

    <form method="POST" action="{{ $nouvelle ? route('admin.boutique.offres.store') : route('admin.boutique.offres.update', $offre->id) }}">
        @csrf
        @unless($nouvelle) @method('PATCH') @endunless

        <div class="row">
            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Présentation</h3></div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="control-label" for="nom">Nom de l’offre</label>
                            <input type="text" id="nom" name="nom" class="form-control" required maxlength="191" value="{{ $valeur('nom') }}" placeholder="Ex. : Starter, Pro, Ultime…">
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="slug">Adresse <span class="field-optional"></span></label>
                            <div class="input-group">
                                <span class="input-group-addon">/boutique/offre/</span>
                                <input type="text" id="slug" name="slug" class="form-control" maxlength="191" value="{{ $valeur('slug') }}" placeholder="générée depuis le nom">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="description">Description <span class="field-optional"></span></label>
                            <textarea id="description" name="description" class="form-control" rows="2" maxlength="2000" placeholder="Ex. : Idéal pour jouer entre amis, jusqu’à 10 joueurs.">{{ $valeur('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="atouts">Points forts en plus <span class="field-optional"></span></label>
                            <textarea id="atouts" name="atouts" class="form-control" rows="3" maxlength="2000" placeholder="Une ligne par point fort, ex. : Protection anti-DDoS">{{ $valeur('atouts') }}</textarea>
                            <p class="text-muted small">Une ligne par point fort. Les ressources (mémoire, processeur…) sont déjà affichées automatiquement.</p>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="prix">Prix ({{ \Pterodactyl\Boutique\Reglages::DEVISES[$r->devise()] ?? $r->devise() }})</label>
                                <input type="text" id="prix" name="prix" class="form-control" required inputmode="decimal" value="{{ $prix }}" placeholder="9,99">
                            </div>
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="periode">Facturation</label>
                                <select id="periode" name="periode" class="form-control">
                                    @foreach($periodes as $code => [, , $libelle])
                                        <option value="{{ $code }}" @selected(old('periode', $periodeActuelle) === $code)>{{ $libelle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="ordre">Ordre d’affichage</label>
                                <input type="number" id="ordre" name="ordre" class="form-control" min="0" value="{{ $valeur('ordre', 0) }}">
                            </div>
                        </div>
                        <p class="text-muted small no-margin">Modifier le prix ne change rien pour les abonnements en cours : ils gardent le prix de leur commande.</p>
                    </div>
                </div>

                <div class="box">
                    <div class="box-header with-border"><h3 class="box-title">Disponibilité</h3></div>
                    <div class="box-body">
                        <div class="checkbox checkbox-primary">
                            <input type="hidden" name="active" value="0">
                            <input type="checkbox" id="active" name="active" value="1" @checked(old('active', $offre->active))>
                            <label for="active">Visible dans la boutique</label>
                        </div>
                        <div class="checkbox checkbox-primary">
                            <input type="hidden" name="mise_en_avant" value="0">
                            <input type="checkbox" id="mise_en_avant" name="mise_en_avant" value="1" @checked(old('mise_en_avant', $offre->mise_en_avant))>
                            <label for="mise_en_avant">Mettre en avant (badge « Populaire », affichée sur l’accueil)</label>
                        </div>
                        <div class="form-group" style="margin-top: 15px">
                            <label class="control-label" for="stock">Nombre maximum d’abonnements <span class="field-optional"></span></label>
                            <input type="number" id="stock" name="stock" class="form-control" min="0" value="{{ $valeur('stock') }}" placeholder="Illimité">
                            <p class="text-muted small">Laisse vide pour ne pas limiter. Dans tous les cas, l’offre passe « Complet » si plus aucun nœud n’a la place.</p>
                        </div>
                        <div class="form-group no-margin-bottom">
                            <label class="control-label" for="emplacements">Emplacements <span class="field-optional"></span></label>
                            <select id="emplacements" name="emplacements[]" class="form-control" multiple>
                                @foreach($emplacements as $emplacement)
                                    <option value="{{ $emplacement->id }}" @selected(in_array($emplacement->id, $emplacementsChoisis, true))>{{ $emplacement->short }}{{ $emplacement->long ? ' — ' . $emplacement->long : '' }} ({{ $emplacement->nodes_count }} nœud{{ $emplacement->nodes_count > 1 ? 's' : '' }})</option>
                                @endforeach
                            </select>
                            <p class="text-muted small">Vide = tous les emplacements. Seuls les nœuds <strong>publics</strong> reçoivent des serveurs (déploiement automatique de Pterodactyl).</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Ressources du serveur</h3></div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="memoire">Mémoire</label>
                                <div class="input-group">
                                    <input type="number" id="memoire" name="memoire" class="form-control" min="0" required value="{{ $valeur('memoire', 4096) }}">
                                    <span class="input-group-addon">Mo</span>
                                </div>
                                <p class="text-muted small"><span data-taille="memoire"></span>1 Go = 1024 Mo. 0 = illimité.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="disque">Stockage</label>
                                <div class="input-group">
                                    <input type="number" id="disque" name="disque" class="form-control" min="0" required value="{{ $valeur('disque', 20480) }}">
                                    <span class="input-group-addon">Mo</span>
                                </div>
                                <p class="text-muted small"><span data-taille="disque"></span>0 = illimité.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="cpu">Processeur</label>
                                <div class="input-group">
                                    <input type="number" id="cpu" name="cpu" class="form-control" min="0" required value="{{ $valeur('cpu', 200) }}">
                                    <span class="input-group-addon">%</span>
                                </div>
                                <p class="text-muted small">100 % = un cœur complet. 0 = illimité.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="swap">Swap</label>
                                <div class="input-group">
                                    <input type="number" id="swap" name="swap" class="form-control" min="-1" required value="{{ $valeur('swap', 0) }}">
                                    <span class="input-group-addon">Mo</span>
                                </div>
                                <p class="text-muted small">0 = désactivé, -1 = illimité.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label class="control-label" for="io">Poids des E/S disque</label>
                                <input type="number" id="io" name="io" class="form-control" min="10" max="1000" required value="{{ $valeur('io', 500) }}">
                                <p class="text-muted small">Entre 10 et 1000 (500 par défaut).</p>
                            </div>
                        </div>
                        <hr style="margin-top: 0">
                        <div class="row">
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="bases_de_donnees">Bases de données</label>
                                <input type="number" id="bases_de_donnees" name="bases_de_donnees" class="form-control" min="0" required value="{{ $valeur('bases_de_donnees', 0) }}">
                            </div>
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="sauvegardes">Sauvegardes</label>
                                <input type="number" id="sauvegardes" name="sauvegardes" class="form-control" min="0" required value="{{ $valeur('sauvegardes', 0) }}">
                            </div>
                            <div class="form-group col-sm-4">
                                <label class="control-label" for="ports">Ports en plus</label>
                                <input type="number" id="ports" name="ports" class="form-control" min="0" required value="{{ $valeur('ports', 0) }}">
                            </div>
                        </div>
                        <p class="text-muted small no-margin">Le client peut ensuite créer lui-même ces bases, sauvegardes et ports depuis le panel. Le serveur reçoit toujours un port principal. Pour que le client puisse ajouter ses ports en plus, active Paramètres → Avancé → « Création automatique d’adresses » (en anglais : Automatic Allocation Creation) et donne-lui une plage de ports libres.</p>
                    </div>
                </div>

                <div class="box">
                    <div class="box-header with-border"><h3 class="box-title">Jeux proposés</h3></div>
                    <div class="box-body">
                        <div class="form-group no-margin-bottom">
                            <select id="eggs" name="eggs[]" class="form-control" multiple required>
                                @foreach($nests as $nest)
                                    @if($nest->eggs->isNotEmpty())
                                        <optgroup label="{{ $nest->name }}">
                                            @foreach($nest->eggs as $egg)
                                                <option value="{{ $egg->id }}" @selected(in_array($egg->id, $eggsChoisis, true))>{{ $egg->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                            <p class="text-muted small">Le client choisit son jeu parmi ceux-ci au moment de commander. Le serveur est créé avec l’image Docker et les variables par défaut du jeu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp; {{ $nouvelle ? 'Créer l’offre' : 'Enregistrer' }}</button>
                        <a href="{{ route('admin.boutique.offres') }}" class="btn btn-default">Annuler</a>
                        @unless($nouvelle)
                            <button type="submit" form="supprimer-offre" class="btn btn-danger pull-right"><i class="fa fa-trash"></i>&nbsp; Supprimer</button>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    </form>

    @unless($nouvelle)
        <form method="POST" action="{{ route('admin.boutique.offres.destroy', $offre->id) }}" id="supprimer-offre"
              onsubmit="return confirm('Supprimer cette offre ? Si des abonnements sont en cours, elle sera seulement masquée.');">
            @csrf
            @method('DELETE')
        </form>
    @endunless
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#eggs').select2({ placeholder: 'Choisis un ou plusieurs jeux', width: '100%' });
        $('#emplacements').select2({ placeholder: 'Tous les emplacements', width: '100%', allowClear: true });

        // Aperçu en Go sous les champs en Mo.
        function apercuTaille(champ) {
            var valeur = parseInt($('#' + champ).val(), 10) || 0;
            var texte = valeur <= 0 ? 'Illimité. ' : (valeur >= 1024 ? (Math.round(valeur / 1024 * 10) / 10).toString().replace('.', ',') + ' Go. ' : valeur + ' Mo. ');
            $('[data-taille="' + champ + '"]').text(texte);
        }
        ['memoire', 'disque'].forEach(function (champ) {
            apercuTaille(champ);
            $('#' + champ).on('input', function () { apercuTaille(champ); });
        });
    </script>
@endsection
