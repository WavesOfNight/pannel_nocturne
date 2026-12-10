@extends('layouts.admin')

@section('title')
    Nests &rarr; Nouvel egg
@endsection

@section('content-header')
    <h1>Nouvel egg<small>Crée un nouvel egg à attribuer aux serveurs.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.nests') }}">Nests</a></li>
        <li class="active">Nouvel egg</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.nests.egg.new') }}" method="POST">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Configuration</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pNestId" class="form-label">Nest associé</label>
                                <div>
                                    <select name="nest_id" id="pNestId">
                                        @foreach($nests as $nest)
                                            <option value="{{ $nest->id }}" {{ old('nest_id') != $nest->id ?: 'selected' }}>{{ $nest->name }} &lt;{{ $nest->author }}&gt;</option>
                                        @endforeach
                                    </select>
                                    <p class="text-muted small">Un nest est une catégorie : il peut contenir plusieurs eggs, idéalement liés entre eux.</p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="pName" class="form-label">Nom</label>
                                <input type="text" id="pName" name="name" value="{{ old('name') }}" class="form-control" />
                                <p class="text-muted small">Nom simple et lisible pour identifier cet egg. C’est le type de serveur de jeu que verront les utilisateurs.</p>
                            </div>
                            <div class="form-group">
                                <label for="pDescription" class="form-label">Description</label>
                                <textarea id="pDescription" name="description" class="form-control" rows="8">{{ old('description') }}</textarea>
                                <p class="text-muted small">Description de cet egg.</p>
                            </div>
                            <div class="form-group">
                                <div class="checkbox checkbox-primary no-margin-bottom">
                                    <input id="pForceOutgoingIp" name="force_outgoing_ip" type="checkbox" value="1" {{ \Pterodactyl\Helpers\Utilities::checked('force_outgoing_ip', 0) }} />
                                    <label for="pForceOutgoingIp" class="strong">Forcer l’IP sortante</label>
                                    <p class="text-muted small">
                                        Force tout le trafic réseau sortant à utiliser (via NAT) l’adresse IP principale du serveur comme IP source.
                                        Nécessaire au bon fonctionnement de certains jeux quand le nœud dispose de plusieurs adresses IP publiques.
                                        <br>
                                        <strong>
                                            Activer cette option désactive le réseau interne pour tous les serveurs utilisant cet egg :
                                            ils ne pourront plus joindre en interne les autres serveurs du même nœud.
                                        </strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pDockerImage" class="control-label">Images Docker</label>
                                <textarea id="pDockerImages" name="docker_images" rows="4" placeholder="ghcr.io/pterodactyl/yolks" class="form-control">{{ old('docker_images') }}</textarea>
                                <p class="text-muted small">Images Docker disponibles pour les serveurs utilisant cet egg, une par ligne. Si plusieurs sont indiquées, les utilisateurs pourront choisir dans cette liste.</p>
                            </div>
                            <div class="form-group">
                                <label for="pStartup" class="control-label">Commande de démarrage</label>
                                <textarea id="pStartup" name="startup" class="form-control" rows="10">{{ old('startup') }}</textarea>
                                <p class="text-muted small">Commande de démarrage par défaut des nouveaux serveurs créés avec cet egg. Elle reste modifiable serveur par serveur.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigFeatures" class="control-label">Fonctionnalités</label>
                                <div>
                                    <select class="form-control" name="features[]" id="pConfigFeatures" multiple>
                                    </select>
                                    <p class="text-muted small">Fonctionnalités supplémentaires de l’egg. Utile pour configurer des modifications additionnelles du panel.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Gestion du processus</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="alert alert-warning">
                                <p>Tous les champs sont obligatoires, sauf si tu choisis un egg dans la liste « Copier les réglages de » : les champs laissés vides reprendront alors ses valeurs.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pConfigFrom" class="form-label">Copier les réglages de</label>
                                <select name="config_from" id="pConfigFrom" class="form-control">
                                    <option value="">Aucun</option>
                                </select>
                                <p class="text-muted small">Pour reprendre par défaut les réglages d’un autre egg, choisis-le dans la liste ci-dessus.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigStop" class="form-label">Commande d’arrêt</label>
                                <input type="text" id="pConfigStop" name="config_stop" class="form-control" value="{{ old('config_stop') }}" />
                                <p class="text-muted small">Commande envoyée au processus du serveur pour l’arrêter proprement. Pour envoyer un <code>SIGINT</code>, saisis <code>^C</code>.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigLogs" class="form-label">Configuration des journaux</label>
                                <textarea data-action="handle-tabs" id="pConfigLogs" name="config_logs" class="form-control" rows="6">{{ old('config_logs') }}</textarea>
                                <p class="text-muted small">Représentation JSON de l’emplacement des fichiers journaux, et de la création ou non de journaux personnalisés par le daemon.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pConfigFiles" class="form-label">Fichiers de configuration</label>
                                <textarea data-action="handle-tabs" id="pConfigFiles" name="config_files" class="form-control" rows="6">{{ old('config_files') }}</textarea>
                                <p class="text-muted small">Représentation JSON des fichiers de configuration à modifier et des parties à changer.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigStartup" class="form-label">Configuration du démarrage</label>
                                <textarea data-action="handle-tabs" id="pConfigStartup" name="config_startup" class="form-control" rows="6">{{ old('config_startup') }}</textarea>
                                <p class="text-muted small">Représentation JSON des valeurs que le daemon doit repérer au démarrage d’un serveur pour savoir qu’il est prêt.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-success btn-sm pull-right">Créer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    {!! Theme::js('vendor/lodash/lodash.js') !!}
    <script>
    $(document).ready(function() {
        $('#pNestId').select2().change();
        $('#pConfigFrom').select2();
    });
    $('#pNestId').on('change', function (event) {
        $('#pConfigFrom').html('<option value="">Aucun</option>').select2({
            data: $.map(_.get(Pterodactyl.nests, $(this).val() + '.eggs', []), function (item) {
                return {
                    id: item.id,
                    text: item.name + ' <' + item.author + '>',
                };
            }),
        });
    });
    $('textarea[data-action="handle-tabs"]').on('keydown', function(event) {
        if (event.keyCode === 9) {
            event.preventDefault();

            var curPos = $(this)[0].selectionStart;
            var prepend = $(this).val().substr(0, curPos);
            var append = $(this).val().substr(curPos);

            $(this).val(prepend + '    ' + append);
        }
    });
    $('#pConfigFeatures').select2({
        tags: true,
        selectOnClose: false,
        tokenSeparators: [',', ' '],
    });
    </script>
@endsection
