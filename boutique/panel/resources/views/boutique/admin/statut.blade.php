@php
    $classes = ['vert' => 'label-success', 'orange' => 'label-warning', 'rouge' => 'label-danger', 'gris' => 'label-default'];
@endphp
<span class="label {{ $classes[$abonnement->couleurStatut()] ?? 'label-default' }}">{{ $abonnement->libelleStatut() }}</span>
