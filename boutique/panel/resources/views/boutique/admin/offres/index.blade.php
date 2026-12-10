@extends('layouts.admin')

@php use Pterodactyl\Boutique\Format; @endphp

@section('title')
    Boutique — Offres
@endsection

@section('content-header')
    <h1>Offres<small>Ce que tes clients peuvent commander.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li class="active">Offres</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'offres'])

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Offres</h3>
                    <div class="box-tools">
                        <a href="{{ route('admin.boutique.offres.create') }}" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>&nbsp; Nouvelle offre</a>
                    </div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>Ordre</th>
                                <th>Nom</th>
                                <th>Prix</th>
                                <th>Ressources</th>
                                <th class="text-center">Jeux</th>
                                <th class="text-center">En cours</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Visible</th>
                                <th></th>
                            </tr>
                            @forelse($offres as $offre)
                                <tr>
                                    <td class="text-muted">{{ $offre->ordre }}</td>
                                    <td>
                                        <a href="{{ route('admin.boutique.offres.edit', $offre->id) }}"><strong>{{ $offre->nom }}</strong></a>
                                        @if($offre->mise_en_avant)<span class="label label-primary">Populaire</span>@endif
                                        <br><code class="small">/boutique/offre/{{ $offre->slug }}</code>
                                    </td>
                                    <td>{{ $offre->prixTexte() }} <span class="text-muted">/ {{ $offre->periodeTexte() }}</span></td>
                                    <td class="small">
                                        {{ Format::taille($offre->memoire) }} · {{ Format::cpu($offre->cpu) }} · {{ Format::taille($offre->disque) }}<br>
                                        <span class="text-muted">{{ $offre->bases_de_donnees }} BDD · {{ $offre->sauvegardes }} sauvegardes · {{ $offre->ports }} port(s) en plus</span>
                                    </td>
                                    <td class="text-center">{{ count($offre->eggs ?? []) }}</td>
                                    <td class="text-center">{{ $offre->en_cours }}</td>
                                    <td class="text-center">{{ $offre->stock === null ? '∞' : max(0, $offre->stock - $offre->en_cours) . ' / ' . $offre->stock }}</td>
                                    <td class="text-center">
                                        @if($offre->active)
                                            <i class="fa fa-check-circle text-green"></i>
                                        @else
                                            <i class="fa fa-eye-slash text-muted"></i>
                                        @endif
                                    </td>
                                    <td class="text-right" style="white-space: nowrap">
                                        <a href="{{ route('boutique.offre', $offre->slug) }}" target="_blank" rel="noopener" class="btn btn-xs btn-default" title="Voir dans la boutique"><i class="fa fa-external-link"></i></a>
                                        <a href="{{ route('admin.boutique.offres.create', ['copie' => $offre->id]) }}" class="btn btn-xs btn-default" title="Dupliquer"><i class="fa fa-clone"></i></a>
                                        <a href="{{ route('admin.boutique.offres.edit', $offre->id) }}" class="btn btn-xs btn-primary" title="Modifier"><i class="fa fa-pencil"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center" style="padding: 40px">
                                        <p class="text-muted">Aucune offre pour l’instant.</p>
                                        <a href="{{ route('admin.boutique.offres.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp; Créer ma première offre</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
