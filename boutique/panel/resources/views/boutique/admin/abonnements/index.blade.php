@extends('layouts.admin')

@php
    use Pterodactyl\Boutique\Format;
    use Pterodactyl\Boutique\Models\Abonnement;
    $filtres = ['' => 'Tous', 'actif' => 'Actifs', 'impaye' => 'Paiement en échec', 'resilie' => 'Résiliés', 'expire' => 'Suspendus', 'a_creer' => 'Serveur à créer', 'termine' => 'Terminés', 'en_attente' => 'En attente de paiement'];
@endphp

@section('title')
    Boutique — Abonnements
@endsection

@section('content-header')
    <h1>Abonnements<small>Toutes les commandes de tes clients.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li class="active">Abonnements</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'abonnements'])

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Abonnements</h3>
                    <div class="box-tools">
                        <form action="{{ route('admin.boutique.abonnements') }}" method="GET" style="display:flex; gap:6px; align-items:center;">
                            <select name="statut" class="form-control input-sm" style="width:auto;" onchange="this.form.submit()">
                                @foreach($filtres as $code => $libelle)
                                    <option value="{{ $code }}" @selected($statut === $code)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            <div class="input-group input-group-sm" style="width:240px;">
                                <input type="text" name="q" class="form-control" value="{{ $recherche }}" placeholder="Client, e-mail, serveur, n°…">
                                <div class="input-group-btn">
                                    <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>N°</th>
                                <th>Client</th>
                                <th>Offre</th>
                                <th>Serveur</th>
                                <th>Prix</th>
                                <th>Paiement</th>
                                <th>Fin de période</th>
                                <th>Statut</th>
                            </tr>
                            @forelse($abonnements as $abonnement)
                                <tr>
                                    <td><a href="{{ route('admin.boutique.abonnements.show', $abonnement->id) }}">{{ $abonnement->id }}</a></td>
                                    <td>
                                        <a href="{{ route('admin.users.view', $abonnement->user_id) }}">{{ $abonnement->user->username }}</a><br>
                                        <span class="small text-muted">{{ $abonnement->user->email }}</span>
                                    </td>
                                    <td>{{ $abonnement->offre_nom }}<br><span class="small text-muted">{{ $abonnement->egg?->name ?? '—' }}</span></td>
                                    <td>
                                        @if($abonnement->server)
                                            <a href="{{ route('admin.servers.view', $abonnement->server->id) }}">{{ $abonnement->server->name }}</a>
                                        @else
                                            <span class="text-muted">{{ $abonnement->nom_serveur }}</span>
                                            @if($abonnement->erreur_creation)<i class="fa fa-exclamation-triangle text-red" title="Création échouée"></i>@endif
                                        @endif
                                    </td>
                                    <td>{{ $abonnement->prixTexte() }}<span class="text-muted small"> / {{ $abonnement->periodeTexte() }}</span></td>
                                    <td>{{ $abonnement->nomFournisseur() }}</td>
                                    <td>{{ Format::date($abonnement->fin_periode) }}</td>
                                    <td>@include('boutique.admin.statut', ['abonnement' => $abonnement])</td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted" style="padding: 30px">Aucun abonnement.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($abonnements->hasPages())
                    <div class="box-footer with-border">
                        <div class="col-md-12 text-center">{!! $abonnements->render() !!}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
