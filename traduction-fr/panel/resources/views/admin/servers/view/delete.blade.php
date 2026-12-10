@extends('layouts.admin')

@section('title')
    Serveur — {{ $server->name }} : Suppression
@endsection

@section('content-header')
    <h1>{{ $server->name }}<small>Supprime ce serveur du panel.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.servers') }}">Serveurs</a></li>
        <li><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></li>
        <li class="active">Suppression</li>
    </ol>
@endsection

@section('content')
@include('admin.servers.partials.navigation')
<div class="row">
    <div class="col-md-6">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Supprimer le serveur proprement</h3>
            </div>
            <div class="box-body">
                <p>Tente de supprimer le serveur du panel et du daemon. Si l’un des deux signale une erreur, l’action est annulée.</p>
                <p class="text-danger small">La suppression d’un serveur est irréversible. <strong>Toutes ses données</strong> (fichiers et utilisateurs compris) seront retirées du système.</p>
            </div>
            <div class="box-footer">
                <form id="deleteform" action="{{ route('admin.servers.view.delete', $server->id) }}" method="POST">
                    {!! csrf_field() !!}
                    <button id="deletebtn" class="btn btn-danger">Supprimer ce serveur proprement</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="box box-danger">
            <div class="box-header with-border">
                <h3 class="box-title">Forcer la suppression du serveur</h3>
            </div>
            <div class="box-body">
                <p>Tente de supprimer le serveur du panel et du daemon. Si le daemon ne répond pas ou signale une erreur, la suppression continue quand même.</p>
                <p class="text-danger small">La suppression d’un serveur est irréversible. <strong>Toutes ses données</strong> (fichiers et utilisateurs compris) seront retirées du système. Cette méthode peut laisser des fichiers orphelins sur ton daemon s’il signale une erreur.</p>
            </div>
            <div class="box-footer">
                <form id="forcedeleteform" action="{{ route('admin.servers.view.delete', $server->id) }}" method="POST">
                    {!! csrf_field() !!}
                    <input type="hidden" name="force_delete" value="1" />
                    <button id="forcedeletebtn"" class="btn btn-danger">Forcer la suppression de ce serveur</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('#deletebtn').click(function (event) {
        event.preventDefault();
        swal({
            title: '',
            type: 'warning',
            text: 'Veux-tu vraiment supprimer ce serveur ? Aucun retour possible : toutes les données seront supprimées immédiatement.',
            showCancelButton: true,
            confirmButtonText: 'Supprimer',
            confirmButtonColor: '#d9534f',
            closeOnConfirm: false
        }, function () {
            $('#deleteform').submit()
        });
    });

    $('#forcedeletebtn').click(function (event) {
        event.preventDefault();
        swal({
            title: '',
            type: 'warning',
            text: 'Veux-tu vraiment supprimer ce serveur ? Aucun retour possible : toutes les données seront supprimées immédiatement.',
            showCancelButton: true,
            confirmButtonText: 'Supprimer',
            confirmButtonColor: '#d9534f',
            closeOnConfirm: false
        }, function () {
            $('#forcedeleteform').submit()
        });
    });
    </script>
@endsection
