@extends('layouts.admin')

@php
    use Pterodactyl\Boutique\Format;
    use Pterodactyl\Boutique\Models\Abonnement;
    $paye = in_array($abonnement->statut, [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE], true);
    $lienFournisseur = null;
    if ($abonnement->reference_fournisseur) {
        $lienFournisseur = $abonnement->fournisseur === 'stripe'
            ? 'https://dashboard.stripe.com/' . (str_starts_with($r->get('stripe:secret'), 'sk_live_') || str_starts_with($r->get('stripe:secret'), 'rk_live_') ? '' : 'test/') . 'subscriptions/' . $abonnement->reference_fournisseur
            : 'https://www.' . ($r->get('paypal:mode') === 'live' ? '' : 'sandbox.') . 'paypal.com/billing/subscriptions/' . $abonnement->reference_fournisseur;
    }
@endphp

@section('title')
    Boutique — Abonnement n°{{ $abonnement->id }}
@endsection

@section('content-header')
    <h1>Abonnement n°{{ $abonnement->id }}<small>{{ $abonnement->offre_nom }} — {{ $abonnement->user->username }}</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li><a href="{{ route('admin.boutique.abonnements') }}">Abonnements</a></li>
        <li class="active">N°{{ $abonnement->id }}</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'abonnements'])

    @if($abonnement->erreur_creation && !$abonnement->server_id)
        <div class="callout callout-danger">
            <h4><i class="fa fa-exclamation-triangle"></i>&nbsp; Le serveur n’a pas pu être créé automatiquement</h4>
            <p><code>{{ $abonnement->erreur_creation }}</code></p>
            <p class="small">Corrige la cause (place sur les nœuds publics, ports libres, variables du jeu…) puis relance la création. Tu peux aussi créer le serveur à la main et le lier ci-dessous.</p>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Détails</h3>
                    <div class="box-tools">@include('boutique.admin.statut', ['abonnement' => $abonnement])</div>
                </div>
                <div class="box-body table-responsive no-padding">
                    <table class="table">
                        <tbody>
                            <tr><th style="width: 34%">Client</th><td><a href="{{ route('admin.users.view', $abonnement->user_id) }}">{{ $abonnement->user->username }}</a> — {{ $abonnement->user->name_first }} {{ $abonnement->user->name_last }} &lt;{{ $abonnement->user->email }}&gt;</td></tr>
                            <tr><th>Offre</th><td>
                                @if($abonnement->offre)
                                    <a href="{{ route('admin.boutique.offres.edit', $abonnement->offre_id) }}">{{ $abonnement->offre_nom }}</a>
                                @else
                                    {{ $abonnement->offre_nom }} <span class="text-muted">(offre supprimée)</span>
                                @endif
                            </td></tr>
                            <tr><th>Prix</th><td>{{ $abonnement->prixTexte() }} / {{ $abonnement->periodeTexte() }}</td></tr>
                            <tr><th>Jeu</th><td>{{ $abonnement->egg?->name ?? '—' }}</td></tr>
                            <tr><th>Emplacement</th><td>{{ $abonnement->emplacement?->short ?? 'Automatique' }}</td></tr>
                            <tr><th>Serveur</th><td>
                                @if($abonnement->server)
                                    <a href="{{ route('admin.servers.view', $abonnement->server->id) }}">{{ $abonnement->server->name }}</a>
                                    <code>{{ $abonnement->server->uuidShort }}</code>
                                    @if($abonnement->server->isSuspended())<span class="label label-danger">Suspendu</span>@endif
                                @else
                                    <span class="text-muted">Aucun ({{ $abonnement->nom_serveur }})</span>
                                @endif
                            </td></tr>
                            <tr><th>Moyen de paiement</th><td>
                                {{ $abonnement->nomFournisseur() }}
                                @if($abonnement->reference_fournisseur)
                                    — <code>{{ $abonnement->reference_fournisseur }}</code>
                                    @if($lienFournisseur)<a href="{{ $lienFournisseur }}" target="_blank" rel="noopener" class="small">voir chez {{ $abonnement->nomFournisseur() }} <i class="fa fa-external-link"></i></a>@endif
                                @endif
                            </td></tr>
                            <tr><th>Payé jusqu’au</th><td>{{ Format::date($abonnement->fin_periode, true) }}</td></tr>
                            <tr><th>Commandé le</th><td>{{ Format::date($abonnement->created_at, true) }}</td></tr>
                            @if($abonnement->resilie_le)
                                <tr><th>Résilié le</th><td>{{ Format::date($abonnement->resilie_le, true) }}</td></tr>
                            @endif
                            @if($abonnement->suspendu_le)
                                <tr><th>Suspendu le</th><td>{{ Format::date($abonnement->suspendu_le, true) }}</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="box">
                <div class="box-header with-border"><h3 class="box-title">Paiements</h3></div>
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr><th>Date</th><th>Référence</th><th>Statut</th><th class="text-right">Montant</th></tr>
                            @forelse($abonnement->paiements as $paiement)
                                <tr>
                                    <td>{{ Format::date($paiement->paye_le ?? $paiement->created_at, true) }}</td>
                                    <td><code class="small">{{ $paiement->reference }}</code></td>
                                    <td>
                                        @if($paiement->statut === 'paye')
                                            <span class="label label-success">Payé</span>
                                        @else
                                            <span class="label label-danger">Échoué</span>
                                        @endif
                                    </td>
                                    <td class="text-right">{{ $paiement->montantTexte() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Aucun paiement enregistré.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="box">
                <div class="box-header with-border"><h3 class="box-title">Actions</h3></div>
                <div class="box-body">
                    @if($paye && !$abonnement->server_id)
                        <form method="POST" action="{{ route('admin.boutique.abonnements.relancer', $abonnement->id) }}" style="margin-bottom: 10px">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block"><i class="fa fa-play"></i>&nbsp; Relancer la création du serveur</button>
                        </form>
                        <form method="POST" action="{{ route('admin.boutique.abonnements.lier', $abonnement->id) }}" style="margin-bottom: 18px">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="serveur" class="form-control" placeholder="ID ou identifiant du serveur (ex. 12 ou a1b2c3d4)" maxlength="36" required>
                                <span class="input-group-btn"><button type="submit" class="btn btn-default">Lier</button></span>
                            </div>
                            <p class="text-muted small">Si tu as créé le serveur à la main (il doit appartenir à ce client). L’identifiant court est celui de l’adresse du serveur dans le panel.</p>
                        </form>
                    @endif

                    @if($abonnement->reference_fournisseur || $abonnement->reference_paiement)
                        <form method="POST" action="{{ route('admin.boutique.abonnements.synchroniser', $abonnement->id) }}" style="margin-bottom: 10px">
                            @csrf
                            <button type="submit" class="btn btn-default btn-block"><i class="fa fa-refresh"></i>&nbsp; Relire l’état chez {{ $abonnement->nomFournisseur() }}</button>
                        </form>
                    @endif

                    @if($abonnement->resiliable())
                        <form method="POST" action="{{ route('admin.boutique.abonnements.resilier', $abonnement->id) }}" style="margin-bottom: 10px"
                              onsubmit="return confirm('Résilier à la fin de la période payée ? Plus aucun prélèvement ne sera fait.');">
                            @csrf
                            <input type="hidden" name="mode" value="fin">
                            <button type="submit" class="btn btn-warning btn-block"><i class="fa fa-calendar-times-o"></i>&nbsp; Résilier en fin de période</button>
                        </form>
                    @endif

                    @if(in_array($abonnement->statut, [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE], true))
                        <form method="POST" action="{{ route('admin.boutique.abonnements.resilier', $abonnement->id) }}" style="margin-bottom: 10px"
                              onsubmit="return confirm('Résilier immédiatement et suspendre le serveur ? Aucun remboursement n’est fait automatiquement.');">
                            @csrf
                            <input type="hidden" name="mode" value="immediat">
                            <button type="submit" class="btn btn-danger btn-block"><i class="fa fa-pause"></i>&nbsp; Résilier et suspendre maintenant</button>
                        </form>
                    @endif

                    @if($abonnement->statut !== Abonnement::TERMINE && $abonnement->statut !== Abonnement::EN_ATTENTE)
                        <form method="POST" action="{{ route('admin.boutique.abonnements.resilier', $abonnement->id) }}"
                              onsubmit="return confirm('Terminer l’abonnement et SUPPRIMER DÉFINITIVEMENT le serveur et ses fichiers ?');">
                            @csrf
                            <input type="hidden" name="mode" value="supprimer">
                            <button type="submit" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash"></i>&nbsp; Terminer et supprimer le serveur</button>
                        </form>
                    @endif

                    @if($abonnement->statut === Abonnement::TERMINE)
                        <p class="text-muted no-margin">Cet abonnement est terminé : aucune action possible.</p>
                    @endif
                </div>
                <div class="box-footer small text-muted">
                    Les remboursements se font depuis le tableau de bord {{ $abonnement->nomFournisseur() }}.
                </div>
            </div>
        </div>
    </div>
@endsection
