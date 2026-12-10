@extends('layouts.admin')

@section('title')
    Boutique — Favicon
@endsection

@section('content-header')
    <h1>Favicon<small>L’icône du site dans les onglets, favoris et écrans d’accueil.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.boutique') }}">Boutique</a></li>
        <li class="active">Favicon</li>
    </ol>
@endsection

@section('content')
    @include('boutique.admin.nav', ['onglet' => 'favicon'])

    @if(!$gd)
        <div class="callout callout-danger">L’extension PHP <strong>GD</strong> est introuvable : installe le paquet <code>php-gd</code> (ex. <code>apt install php8.3-gd</code>) puis redémarre PHP-FPM.</div>
    @elseif(!$ecriture)
        <div class="callout callout-danger">Le dossier <code>public/favicons</code> n’est pas accessible en écriture par le serveur web. Corrige les droits, par exemple : <code>chown -R www-data:www-data /var/www/pterodactyl/public/favicons</code></div>
    @endif

    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Changer la favicon</h3></div>
                <form method="POST" action="{{ route('admin.boutique.favicon.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label class="control-label" for="image">Image</label>
                            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp,image/gif" required class="form-control" style="height: auto">
                            <p class="text-muted small">PNG, JPG, WEBP ou GIF, 5 Mo maximum. Idéalement une image <strong>carrée</strong> d’au moins <strong>512 × 512 px</strong>, avec un fond transparent.</p>
                        </div>
                        <p class="small">Toutes les tailles sont générées automatiquement (16 px pour les onglets jusqu’à 512 px pour Android), ainsi que <code>favicon.ico</code>. La favicon change partout : panel, administration, page d’accueil et boutique.</p>
                        <div id="apercu-nouvelle" style="display: none; margin-top: 15px">
                            <label class="control-label">Aperçu</label>
                            <div style="display: flex; align-items: flex-end; gap: 18px">
                                <img data-apercu width="64" height="64" style="object-fit: contain; border-radius: 12px; background: rgba(255,255,255,.04)" alt="">
                                <img data-apercu width="32" height="32" style="object-fit: contain" alt="">
                                <img data-apercu width="16" height="16" style="object-fit: contain" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" @disabled(!$gd || !$ecriture)><i class="fa fa-upload"></i>&nbsp; Mettre à jour la favicon</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="box">
                <div class="box-header with-border"><h3 class="box-title">Favicon actuelle</h3></div>
                <div class="box-body">
                    <div style="display: flex; align-items: flex-end; gap: 18px">
                        <img src="/favicons/android-chrome-192x192.png?v={{ $version }}" width="96" height="96" style="object-fit: contain; border-radius: 16px; background: rgba(255,255,255,.04)" alt="Favicon actuelle">
                        <img src="/favicons/favicon-32x32.png?v={{ $version }}" width="32" height="32" alt="">
                        <img src="/favicons/favicon-16x16.png?v={{ $version }}" width="16" height="16" alt="">
                    </div>
                    <p class="text-muted small" style="margin-top: 15px">Après un changement, ton navigateur peut garder l’ancienne icône en cache : recharge avec <kbd>Ctrl</kbd> + <kbd>F5</kbd>.</p>
                </div>
                @if($sauvegarde)
                    <div class="box-footer">
                        <form method="POST" action="{{ route('admin.boutique.favicon.restaurer') }}" onsubmit="return confirm('Remettre la favicon d’origine ?');">
                            @csrf
                            <button type="submit" class="btn btn-default btn-sm"><i class="fa fa-undo"></i>&nbsp; Restaurer la favicon d’origine</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('footer-scripts')
    @parent
    <style>
        #image::file-selector-button {
            margin-right: 10px;
            padding: 5px 12px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 6px;
            background: rgba(124, 92, 255, .18);
            color: inherit;
            font: inherit;
            cursor: pointer;
        }
        #image::file-selector-button:hover { background: rgba(124, 92, 255, .3); }
    </style>
    <script>
        $('#image').on('change', function () {
            var fichier = this.files && this.files[0];
            if (!fichier) {
                $('#apercu-nouvelle').hide();
                return;
            }
            var adresse = URL.createObjectURL(fichier);
            $('[data-apercu]').attr('src', adresse);
            $('#apercu-nouvelle').show();
        });
    </script>
@endsection
