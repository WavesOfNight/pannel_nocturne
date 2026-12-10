@extends('layouts.admin')

@php
    use Pterodactyl\Boutique\Format;
    $maxGraphique = max(1, collect($graphique)->max('montant'));
@endphp

@section('title')
    Boutique
@endsection

@section('content-header')
    <h1>Boutique<small>Abonnements, revenus et état de la configuration.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Boutique</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'tableau'])

    @if($aCreer->isNotEmpty())
        <div class="callout callout-danger">
            <h4><i class="fa fa-exclamation-triangle"></i>&nbsp; {{ $aCreer->count() }} serveur{{ $aCreer->count() > 1 ? 's' : '' }} payé{{ $aCreer->count() > 1 ? 's' : '' }} à créer</h4>
            <p>La création automatique a échoué pour :
                @foreach($aCreer as $abonnement)
                    <a href="{{ route('admin.boutique.abonnements.show', $abonnement->id) }}">n°{{ $abonnement->id }} ({{ $abonnement->user->username }})</a>@if(!$loop->last), @endif
                @endforeach
            . Ouvre l’abonnement pour voir l’erreur et relancer la création.</p>
        </div>
    @endif

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-blue"><i class="fa fa-server"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Abonnements</span>
                    <span class="info-box-number">{{ $stats['actifs'] }}</span>
                    <span class="text-muted small">{{ $stats['clients'] }} client{{ $stats['clients'] > 1 ? 's' : '' }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-refresh"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Revenu mensuel</span>
                    <span class="info-box-number">{{ Format::prix($stats['mensuel'], $devise) }}</span>
                    <span class="text-muted small">abonnements actifs, ramenés au mois</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-purple"><i class="fa fa-calendar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Encaissé ce mois</span>
                    <span class="info-box-number">{{ Format::prix($stats['mois'], $devise) }}</span>
                    <span class="text-muted small">{{ Format::prix($stats['total'], $devise) }} depuis le début</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon {{ $stats['impayes'] > 0 ? 'bg-yellow' : 'bg-gray' }}"><i class="fa fa-exclamation-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Impayés</span>
                    <span class="info-box-number">{{ $stats['impayes'] }}</span>
                    <a class="small" href="{{ route('admin.boutique.abonnements', ['statut' => 'impaye']) }}">Voir la liste</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Encaissements des 6 derniers mois</h3>
                </div>
                <div class="box-body">
                    <div style="display: flex; align-items: flex-end; gap: 14px; height: 190px; padding-top: 10px">
                        @foreach($graphique as $mois)
                            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%">
                                <small class="text-muted" style="margin-bottom: 6px; white-space: nowrap">{{ $mois['montant'] > 0 ? Format::prix($mois['montant'], $devise) : '' }}</small>
                                <div title="{{ Format::prix($mois['montant'], $devise) }}" style="width: 100%; max-width: 64px; height: {{ max(3, round($mois['montant'] / $maxGraphique * 140)) }}px; border-radius: 8px 8px 3px 3px; background: linear-gradient(180deg, #7d87f8, #4a53e2); opacity: {{ $mois['montant'] > 0 ? 1 : 0.25 }}"></div>
                                <small style="margin-top: 8px">{{ $mois['libelle'] }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Configuration</h3>
                </div>
                <div class="box-body no-padding">
                    <ul class="nav nav-stacked">
                        @foreach($verifications as [$libelle, $ok, $lien, $action])
                            <li>
                                <a href="{{ $lien ?? 'javascript:void(0)' }}" style="display: flex; gap: 10px; align-items: flex-start">
                                    <i class="fa {{ $ok ? 'fa-check-circle text-green' : 'fa-circle-o text-yellow' }}" style="margin-top: 3px"></i>
                                    <span style="flex: 1">
                                        <span style="display: block; color: #e3e6f8">{{ $libelle }}</span>
                                        @unless($ok)<small class="text-muted">{{ $action }}</small>@endunless
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="box-footer small text-muted">
                    Dernière vérification automatique : {{ $derniereVerification ? Format::date($derniereVerification, true) : 'jamais (le cron du panel tourne-t-il ?)' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Derniers abonnements</h3>
                    <div class="box-tools"><a href="{{ route('admin.boutique.abonnements') }}" class="btn btn-xs btn-default">Tout voir</a></div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr><th>N°</th><th>Client</th><th>Offre</th><th>Statut</th></tr>
                            @forelse($derniersAbonnements as $abonnement)
                                <tr>
                                    <td><a href="{{ route('admin.boutique.abonnements.show', $abonnement->id) }}">{{ $abonnement->id }}</a></td>
                                    <td>{{ $abonnement->user->username }}</td>
                                    <td>{{ $abonnement->offre_nom }}</td>
                                    <td>@include('boutique.admin.statut', ['abonnement' => $abonnement])</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Aucun abonnement pour l’instant.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Derniers paiements</h3>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr><th>Date</th><th>Client</th><th>Moyen</th><th class="text-right">Montant</th></tr>
                            @forelse($derniersPaiements as $paiement)
                                <tr>
                                    <td>{{ Format::date($paiement->paye_le ?? $paiement->created_at) }}</td>
                                    <td><a href="{{ route('admin.boutique.abonnements.show', $paiement->abonnement_id) }}">{{ $paiement->abonnement?->user?->username ?? '—' }}</a></td>
                                    <td>{{ \Pterodactyl\Boutique\Models\Abonnement::FOURNISSEURS[$paiement->fournisseur] ?? $paiement->fournisseur }}</td>
                                    <td class="text-right">
                                        @if($paiement->statut === 'paye')
                                            {{ $paiement->montantTexte() }}
                                        @else
                                            <span class="label label-danger">Échoué</span> {{ $paiement->montantTexte() }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Aucun paiement pour l’instant.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
