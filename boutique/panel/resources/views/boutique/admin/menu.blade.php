{{-- Menu « Boutique » de la barre latérale de l'administration (ajouté par Nocturne Boutique). --}}
@php $routeBoutique = (string) Route::currentRouteName(); @endphp
<li class="header">BOUTIQUE</li>
<li class="{{ $routeBoutique === 'admin.boutique' ? 'active' : '' }}">
    <a href="{{ route('admin.boutique') }}">
        <i class="fa fa-shopping-cart"></i> <span>Vue d’ensemble</span>
    </a>
</li>
<li class="{{ str_starts_with($routeBoutique, 'admin.boutique.offres') ? 'active' : '' }}">
    <a href="{{ route('admin.boutique.offres') }}">
        <i class="fa fa-tags"></i> <span>Offres</span>
    </a>
</li>
<li class="{{ str_starts_with($routeBoutique, 'admin.boutique.abonnements') ? 'active' : '' }}">
    <a href="{{ route('admin.boutique.abonnements') }}">
        <i class="fa fa-refresh"></i> <span>Abonnements</span>
    </a>
</li>
<li class="{{ str_starts_with($routeBoutique, 'admin.boutique.reglages') ? 'active' : '' }}">
    <a href="{{ route('admin.boutique.reglages') }}">
        <i class="fa fa-credit-card"></i> <span>Réglages et paiements</span>
    </a>
</li>
<li class="{{ str_starts_with($routeBoutique, 'admin.boutique.favicon') ? 'active' : '' }}">
    <a href="{{ route('admin.boutique.favicon') }}">
        <i class="fa fa-picture-o"></i> <span>Favicon</span>
    </a>
</li>
