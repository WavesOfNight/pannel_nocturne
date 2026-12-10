@extends('layouts.admin')

@section('title')
    Nœuds &rarr; Nouveau
@endsection

@section('content-header')
    <h1>Nouveau nœud<small>Crée un nœud local ou distant sur lequel installer des serveurs.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.nodes') }}">Nœuds</a></li>
        <li class="active">Nouveau</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.nodes.new') }}" method="POST">
    <div class="row">
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Informations de base</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label for="pName" class="form-label">Nom</label>
                        <input type="text" name="name" id="pName" class="form-control" value="{{ old('name') }}"/>
                        <p class="text-muted small">Caractères autorisés : <code>a-zA-Z0-9_.-</code> et <code>[Espace]</code> (de 1 à 100 caractères).</p>
                    </div>
                    <div class="form-group">
                        <label for="pDescription" class="form-label">Description</label>
                        <textarea name="description" id="pDescription" rows="4" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="pLocationId" class="form-label">Emplacement</label>
                        <select name="location_id" id="pLocationId">
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ $location->id != old('location_id') ?: 'selected' }}>{{ $location->short }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Visibilité du nœud</label>
                        <div>
                            <div class="radio radio-success radio-inline">

                                <input type="radio" id="pPublicTrue" value="1" name="public" checked>
                                <label for="pPublicTrue"> Public </label>
                            </div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pPublicFalse" value="0" name="public">
                                <label for="pPublicFalse"> Privé </label>
                            </div>
                        </div>
                        <p class="text-muted small">En rendant un nœud <code>privé</code>, tu empêches le déploiement automatique sur ce nœud.
                    </div>
                    <div class="form-group">
                        <label for="pFQDN" class="form-label">FQDN</label>
                        <input type="text" name="fqdn" id="pFQDN" class="form-control" value="{{ old('fqdn') }}"/>
                        <p class="text-muted small">Saisis le nom de domaine (par ex. <code>node.example.com</code>) utilisé pour se connecter au daemon. Une adresse IP ne peut être utilisée <em>que</em> si ce nœud n’utilise pas SSL.</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Communication via SSL</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pSSLTrue" value="https" name="scheme" checked>
                                <label for="pSSLTrue"> Connexion SSL (HTTPS)</label>
                            </div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pSSLFalse" value="http" name="scheme" @if(request()->isSecure()) disabled @endif>
                                <label for="pSSLFalse"> Connexion HTTP</label>
                            </div>
                        </div>
                        @if(request()->isSecure())
                            <p class="text-danger small">Ton panel utilise une connexion sécurisée : pour que les navigateurs puissent joindre ton nœud, celui-ci <strong>doit</strong> utiliser SSL.</p>
                        @else
                            <p class="text-muted small">Dans la plupart des cas, choisis une connexion SSL. Si tu utilises une adresse IP ou ne veux pas du tout de SSL, choisis une connexion HTTP.</p>
                        @endif
                    </div>
                    <div class="form-group">
                        <label class="form-label">Derrière un proxy</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pProxyFalse" value="0" name="behind_proxy" checked>
                                <label for="pProxyFalse"> Pas de proxy </label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" id="pProxyTrue" value="1" name="behind_proxy">
                                <label for="pProxyTrue"> Derrière un proxy </label>
                            </div>
                        </div>
                        <p class="text-muted small">Si le daemon fonctionne derrière un proxy comme Cloudflare, coche cette option pour qu’il ne cherche pas de certificats au démarrage.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Configuration</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDaemonBase" class="form-label">Dossier des fichiers serveurs du daemon</label>
                            <input type="text" name="daemonBase" id="pDaemonBase" class="form-control" value="/var/lib/pterodactyl/volumes" />
                            <p class="text-muted small">Dossier dans lequel les fichiers des serveurs seront stockés. <strong>Si tu es chez OVH, vérifie ton partitionnement : il faudra peut-être utiliser <code>/home/daemon-data</code> pour avoir assez d’espace.</strong></p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pMemory" class="form-label">Mémoire totale</label>
                            <div class="input-group">
                                <input type="text" name="memory" data-multiplicator="true" class="form-control" id="pMemory" value="{{ old('memory') }}"/>
                                <span class="input-group-addon">MiB</span>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pMemoryOverallocate" class="form-label">Surallocation de mémoire</label>
                            <div class="input-group">
                                <input type="text" name="memory_overallocate" class="form-control" id="pMemoryOverallocate" value="{{ old('memory_overallocate') }}"/>
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">Quantité totale de mémoire disponible pour les nouveaux serveurs. Pour autoriser une surallocation, indique le pourcentage voulu. Pour désactiver la vérification, saisis <code>-1</code>. Avec <code>0</code>, aucun serveur ne pourra être créé s’il fait dépasser la limite du nœud.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDisk" class="form-label">Espace disque total</label>
                            <div class="input-group">
                                <input type="text" name="disk" data-multiplicator="true" class="form-control" id="pDisk" value="{{ old('disk') }}"/>
                                <span class="input-group-addon">MiB</span>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pDiskOverallocate" class="form-label">Surallocation de disque</label>
                            <div class="input-group">
                                <input type="text" name="disk_overallocate" class="form-control" id="pDiskOverallocate" value="{{ old('disk_overallocate') }}"/>
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">Quantité totale de espace disque disponible pour les nouveaux serveurs. Pour autoriser une surallocation, indique le pourcentage voulu. Pour désactiver la vérification, saisis <code>-1</code>. Avec <code>0</code>, aucun serveur ne pourra être créé s’il fait dépasser la limite du nœud.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDaemonListen" class="form-label">Port du daemon</label>
                            <input type="text" name="daemonListen" class="form-control" id="pDaemonListen" value="8080" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pDaemonSFTP" class="form-label">Port SFTP du daemon</label>
                            <input type="text" name="daemonSFTP" class="form-control" id="pDaemonSFTP" value="2022" />
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">Le daemon fait tourner son propre conteneur SFTP et n’utilise pas le processus SSHd de la machine physique. <strong>N’utilise pas le même port que celui du SSH de ta machine physique.</strong> Si le daemon fonctionne derrière CloudFlare&reg;, règle son port sur <code>8443</code> pour permettre le passage du WebSocket via SSL.</p>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-success pull-right">Créer le nœud</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#pLocationId').select2();
    </script>
@endsection
