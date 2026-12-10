<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Boutique\Http\Controllers;
use Pterodactyl\Boutique\Http\Controllers\Admin;
use Pterodactyl\Boutique\Http\Middleware\BoutiqueOuverte;
use Pterodactyl\Boutique\Http\Middleware\ConnexionRequise;
use Pterodactyl\Http\Middleware\AdminAuthenticate;
use Pterodactyl\Http\Middleware\RequireTwoFactorAuthentication;

/*
|--------------------------------------------------------------------------
| Nocturne Boutique
|--------------------------------------------------------------------------
| Chargé avant les routes du panel (voir BoutiqueServiceProvider), pour passer
| avant la route « /{react} » de l'interface Pterodactyl.
*/

Route::middleware(['web', 'auth.session', RequireTwoFactorAuthentication::class])->group(function () {
    Route::get('/accueil', [Controllers\AccueilController::class, 'index'])->name('boutique.accueil');
    Route::get('/boutique/statut.json', [Controllers\AccueilController::class, 'statut'])->name('boutique.statut');

    Route::middleware('guest')->group(function () {
        Route::get('/inscription', [Controllers\InscriptionController::class, 'formulaire'])->name('boutique.inscription');
        Route::post('/inscription', [Controllers\InscriptionController::class, 'inscrire'])
            ->middleware('throttle:authentication')
            ->name('boutique.inscription.envoyer');
    });

    Route::prefix('/boutique')->middleware(BoutiqueOuverte::class)->group(function () {
        Route::get('/', [Controllers\BoutiqueController::class, 'catalogue'])->name('boutique.catalogue');
        Route::get('/offre/{offre}', [Controllers\BoutiqueController::class, 'offre'])->name('boutique.offre');

        Route::middleware(ConnexionRequise::class)->group(function () {
            Route::post('/offre/{offre}', [Controllers\BoutiqueController::class, 'commander'])
                ->middleware('throttle:10,1')
                ->name('boutique.commander');
            Route::get('/retour/{abonnement}', [Controllers\BoutiqueController::class, 'retour'])->name('boutique.retour');
            Route::get('/annule/{abonnement}', [Controllers\BoutiqueController::class, 'annule'])->name('boutique.annule');
            Route::get('/merci/{abonnement}', [Controllers\BoutiqueController::class, 'merci'])->name('boutique.merci');
        });
    });

    // « Mes abonnements » reste accessible même si la boutique est fermée aux nouvelles commandes.
    Route::middleware(ConnexionRequise::class)->prefix('/boutique/abonnements')->group(function () {
        Route::get('/', [Controllers\EspaceClientController::class, 'index'])->name('boutique.abonnements');
        Route::post('/{abonnement}/resilier', [Controllers\EspaceClientController::class, 'resilier'])->name('boutique.abonnements.resilier');
        Route::post('/{abonnement}/reprendre', [Controllers\EspaceClientController::class, 'reprendre'])->name('boutique.abonnements.reprendre');
    });
});

// Administration (mêmes protections que /admin).
Route::middleware(['web', 'auth.session', RequireTwoFactorAuthentication::class, AdminAuthenticate::class])
    ->prefix('/admin/boutique')
    ->name('admin.boutique')
    ->group(function () {
        Route::get('/', [Admin\TableauController::class, 'index'])->name('');

        Route::get('/offres', [Admin\OffresController::class, 'index'])->name('.offres');
        Route::get('/offres/nouvelle', [Admin\OffresController::class, 'create'])->name('.offres.create');
        Route::post('/offres', [Admin\OffresController::class, 'store'])->name('.offres.store');
        Route::get('/offres/{offre:id}', [Admin\OffresController::class, 'edit'])->name('.offres.edit');
        Route::patch('/offres/{offre:id}', [Admin\OffresController::class, 'update'])->name('.offres.update');
        Route::delete('/offres/{offre:id}', [Admin\OffresController::class, 'destroy'])->name('.offres.destroy');

        Route::get('/abonnements', [Admin\AbonnementsController::class, 'index'])->name('.abonnements');
        Route::get('/abonnements/{abonnement}', [Admin\AbonnementsController::class, 'show'])->name('.abonnements.show');
        Route::post('/abonnements/{abonnement}/relancer', [Admin\AbonnementsController::class, 'relancer'])->name('.abonnements.relancer');
        Route::post('/abonnements/{abonnement}/lier', [Admin\AbonnementsController::class, 'lier'])->name('.abonnements.lier');
        Route::post('/abonnements/{abonnement}/resilier', [Admin\AbonnementsController::class, 'resilier'])->name('.abonnements.resilier');
        Route::post('/abonnements/{abonnement}/synchroniser', [Admin\AbonnementsController::class, 'synchroniser'])->name('.abonnements.synchroniser');

        Route::get('/reglages', [Admin\ReglagesController::class, 'index'])->name('.reglages');
        Route::patch('/reglages', [Admin\ReglagesController::class, 'update'])->name('.reglages.update');
        Route::post('/reglages/tester/{fournisseur}', [Admin\ReglagesController::class, 'tester'])
            ->where('fournisseur', 'stripe|paypal')
            ->name('.reglages.tester');

        Route::get('/favicon', [Admin\FaviconController::class, 'index'])->name('.favicon');
        Route::post('/favicon', [Admin\FaviconController::class, 'update'])->name('.favicon.update');
        Route::post('/favicon/restaurer', [Admin\FaviconController::class, 'restaurer'])->name('.favicon.restaurer');
    });

// Notifications des fournisseurs de paiement : hors du groupe « web » (pas de session ni de jeton CSRF).
Route::post('/boutique/webhook/stripe', [Controllers\WebhookController::class, 'stripe'])
    ->middleware('throttle:300,1')
    ->name('boutique.webhook.stripe');
Route::post('/boutique/webhook/paypal', [Controllers\WebhookController::class, 'paypal'])
    ->middleware('throttle:300,1')
    ->name('boutique.webhook.paypal');
