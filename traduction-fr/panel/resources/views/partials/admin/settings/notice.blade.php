@section('settings::notice')
    @if(config('pterodactyl.load_environment_only', false))
        <div class="row">
            <div class="col-xs-12">
                <div class="alert alert-danger">
                    Ton panel est configuré pour lire ses paramètres uniquement depuis l’environnement. Indique <code>APP_ENVIRONMENT_ONLY=false</code> dans ton fichier d’environnement (.env) pour pouvoir les modifier ici.
                </div>
            </div>
        </div>
    @endif
@endsection
