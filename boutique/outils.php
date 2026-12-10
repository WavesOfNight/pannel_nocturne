<?php

/*
 * Nocturne Boutique — opérations appelées par install.sh et uninstall.sh.
 *
 *   php outils.php fournisseur-ajouter  <panel>   Déclare la boutique dans config/app.php
 *   php outils.php fournisseur-retirer  <panel>   Retire la boutique de config/app.php
 *   php outils.php abonnements-en-cours <panel>   Nombre d'abonnements encore prélevés
 *   php outils.php supprimer-donnees    <panel>   Supprime tables et réglages de la boutique
 *
 * Codes de sortie : 0 fait, 10 rien à faire, 1 erreur, 3 emplacement introuvable.
 */

const FOURNISSEUR = 'Pterodactyl\\Boutique\\BoutiqueServiceProvider::class';
const ANCRE = 'Pterodactyl\\Providers\\ViewComposerServiceProvider::class,';
const MIGRATION = '2026_12_10_000000_creer_tables_boutique';

[$commande, $panel] = [$argv[1] ?? '', rtrim($argv[2] ?? '', '/')];
if ($panel === '' || !is_file($panel . '/artisan')) {
    fwrite(STDERR, "Panel introuvable : « $panel ».\n");
    exit(1);
}

function laravel(string $panel): Illuminate\Foundation\Application
{
    require $panel . '/vendor/autoload.php';
    $app = require $panel . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    return $app;
}

switch ($commande) {
    case 'fournisseur-ajouter':
        $fichier = $panel . '/config/app.php';
        $contenu = (string) file_get_contents($fichier);
        if (str_contains($contenu, FOURNISSEUR)) {
            exit(10);
        }
        $position = strpos($contenu, ANCRE);
        if ($position === false) {
            exit(3);
        }
        $position += strlen(ANCRE);
        $saut = substr($contenu, $position, 2) === "\r\n" ? "\r\n" : "\n"; // garde les fins de ligne du fichier
        $contenu = substr($contenu, 0, $position) . $saut . '        ' . FOURNISSEUR . ', // nocturne-boutique' . substr($contenu, $position);
        file_put_contents($fichier, $contenu) !== false || exit(1);
        exit(0);

    case 'fournisseur-retirer':
        $fichier = $panel . '/config/app.php';
        $lignes = file($fichier) ?: [];
        $restantes = array_filter($lignes, fn ($ligne) => !str_contains($ligne, FOURNISSEUR));
        if (count($restantes) === count($lignes)) {
            exit(10);
        }
        file_put_contents($fichier, implode('', $restantes)) !== false || exit(1);
        exit(0);

    case 'abonnements-en-cours':
        laravel($panel);
        if (!Illuminate\Support\Facades\Schema::hasTable('boutique_abonnements')) {
            echo "0\n";
            exit(0);
        }
        echo Illuminate\Support\Facades\DB::table('boutique_abonnements')
            ->whereIn('statut', ['actif', 'impaye'])
            ->whereNotNull('reference_fournisseur')
            ->count() . "\n";
        exit(0);

    case 'supprimer-donnees':
        laravel($panel);
        $schema = Illuminate\Support\Facades\Schema::class;
        foreach (['boutique_evenements', 'boutique_paiements', 'boutique_abonnements', 'boutique_offres'] as $table) {
            $schema::dropIfExists($table);
        }
        Illuminate\Support\Facades\DB::table('migrations')->where('migration', MIGRATION)->delete();
        $reglages = Illuminate\Support\Facades\DB::table('settings')->where('key', 'like', 'boutique:%')->delete();
        echo "Tables supprimées, $reglages réglage(s) effacé(s).\n";
        exit(0);

    default:
        fwrite(STDERR, "Commande inconnue : « $commande ».\n");
        exit(1);
}
