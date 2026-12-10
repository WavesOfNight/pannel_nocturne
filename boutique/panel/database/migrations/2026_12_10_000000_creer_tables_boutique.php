<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Nocturne Boutique : offres, abonnements, paiements et suivi des notifications des fournisseurs.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('boutique_offres', function (Blueprint $table) {
            $table->increments('id');
            $table->string('slug', 191)->unique();
            $table->string('nom', 191);
            $table->text('description')->nullable();
            $table->text('atouts')->nullable();
            $table->unsignedInteger('prix');
            $table->string('periode', 10)->default('month');
            $table->unsignedTinyInteger('nombre_periodes')->default(1);
            $table->unsignedInteger('memoire');
            $table->integer('swap')->default(0);
            $table->unsignedInteger('disque');
            $table->unsignedInteger('io')->default(500);
            $table->unsignedInteger('cpu')->default(100);
            $table->unsignedInteger('bases_de_donnees')->default(0);
            $table->unsignedInteger('sauvegardes')->default(0);
            $table->unsignedInteger('ports')->default(0);
            $table->json('eggs');
            $table->json('emplacements')->nullable();
            $table->unsignedInteger('stock')->nullable();
            $table->boolean('mise_en_avant')->default(false);
            $table->boolean('active')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->string('stripe_produit', 191)->nullable();
            $table->string('paypal_produit', 191)->nullable();
            $table->string('paypal_plan', 191)->nullable();
            $table->string('paypal_signature', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('boutique_abonnements', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('offre_id')->nullable();
            $table->string('offre_nom', 191);
            $table->unsignedInteger('egg_id')->nullable();
            $table->unsignedInteger('emplacement_id')->nullable();
            $table->string('nom_serveur', 191);
            $table->unsignedInteger('server_id')->nullable();
            $table->string('fournisseur', 20);
            $table->string('reference_fournisseur', 191)->nullable()->index();
            $table->string('client_fournisseur', 191)->nullable();
            $table->string('reference_paiement', 191)->nullable()->index();
            $table->string('statut', 20)->index();
            $table->unsignedInteger('prix');
            $table->char('devise', 3);
            $table->string('periode', 10);
            $table->unsignedTinyInteger('nombre_periodes');
            $table->timestamp('fin_periode')->nullable();
            $table->timestamp('resilie_le')->nullable();
            $table->timestamp('suspendu_le')->nullable();
            $table->timestamp('creation_lancee_le')->nullable();
            $table->text('erreur_creation')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('offre_id')->references('id')->on('boutique_offres')->nullOnDelete();
            $table->foreign('egg_id')->references('id')->on('eggs')->nullOnDelete();
            $table->foreign('server_id')->references('id')->on('servers')->nullOnDelete();
        });

        Schema::create('boutique_paiements', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('abonnement_id');
            $table->string('fournisseur', 20);
            $table->string('reference', 191);
            $table->unsignedInteger('montant');
            $table->char('devise', 3);
            $table->string('statut', 20);
            $table->timestamp('paye_le')->nullable();
            $table->timestamps();

            $table->unique(['fournisseur', 'reference']);
            $table->foreign('abonnement_id')->references('id')->on('boutique_abonnements')->cascadeOnDelete();
        });

        Schema::create('boutique_evenements', function (Blueprint $table) {
            $table->increments('id');
            $table->string('fournisseur', 20);
            $table->string('identifiant', 191);
            $table->string('type', 191);
            $table->timestamp('created_at')->nullable();

            $table->unique(['fournisseur', 'identifiant']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boutique_evenements');
        Schema::dropIfExists('boutique_paiements');
        Schema::dropIfExists('boutique_abonnements');
        Schema::dropIfExists('boutique_offres');
    }
};
