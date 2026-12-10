{{-- Onglets de l'administration de la boutique. Variable : $onglet. --}}
<div class="row">
    <div class="col-xs-12">
        <div class="nav-tabs-custom nav-tabs-floating">
            <ul class="nav nav-tabs">
                <li @class(['active' => $onglet === 'tableau'])><a href="{{ route('admin.boutique') }}"><i class="fa fa-line-chart"></i>&nbsp; Vue d’ensemble</a></li>
                <li @class(['active' => $onglet === 'offres'])><a href="{{ route('admin.boutique.offres') }}"><i class="fa fa-tags"></i>&nbsp; Offres</a></li>
                <li @class(['active' => $onglet === 'abonnements'])><a href="{{ route('admin.boutique.abonnements') }}"><i class="fa fa-refresh"></i>&nbsp; Abonnements</a></li>
                <li @class(['active' => $onglet === 'reglages'])><a href="{{ route('admin.boutique.reglages') }}"><i class="fa fa-credit-card"></i>&nbsp; Réglages et paiements</a></li>
                <li @class(['active' => $onglet === 'favicon'])><a href="{{ route('admin.boutique.favicon') }}"><i class="fa fa-picture-o"></i>&nbsp; Favicon</a></li>
                <li class="pull-right"><a href="{{ route('boutique.catalogue') }}" target="_blank" rel="noopener"><i class="fa fa-external-link"></i>&nbsp; Voir la boutique</a></li>
                <li class="pull-right"><a href="{{ route('boutique.accueil') }}" target="_blank" rel="noopener"><i class="fa fa-home"></i>&nbsp; Voir l’accueil</a></li>
            </ul>
        </div>
    </div>
</div>
