<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module Objectifs & Évaluation — lot 2 : fiches, objectifs et journal d'audit.
 * Spécification : template DRT du 01/12/2026, onglets 3, 6, 7 et 8 (RG-04, 05, 06, 16, 18, 20).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Une fiche par collaborateur et par campagne (RG-04).
        // Identité, poste, direction et catégorie sont figés à la création de la fiche.
        Schema::create('eval_fiches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campagne_id')->constrained('eval_campagnes')->cascadeOnDelete();
            $table->unsignedBigInteger('agent_id');
            $table->unsignedBigInteger('evaluateur_id')->nullable();   // agent N+1, modifiable par les RH
            $table->string('matricule', 40)->nullable();
            $table->string('nom_complet');
            $table->string('poste')->nullable();
            $table->string('direction')->nullable();
            $table->string('categorie_poste', 40)->nullable();          // code du rang hiérarchique
            $table->string('categorie_libelle')->nullable();
            $table->string('statut', 30)->default('OBJ_BROUILLON');
            $table->timestamp('soumise_le')->nullable();
            $table->timestamp('renvoyee_le')->nullable();
            $table->text('commentaire_renvoi')->nullable();
            $table->date('date_fixation')->nullable();                  // date de validation des objectifs
            $table->unsignedBigInteger('validee_par')->nullable();      // user
            $table->timestamps();

            $table->unique(['campagne_id', 'agent_id']);
            $table->index('agent_id');
            $table->index('evaluateur_id');
            $table->index(['campagne_id', 'statut']);
        });

        // Une ligne par objectif (onglet 3). Les codes sous-dimension et axe renvoient
        // à la copie figée des paramètres de la campagne (RG-03).
        Schema::create('eval_objectifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiche_id')->constrained('eval_fiches')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('sous_dimension_code', 20);
            $table->string('axe_strategique_code', 20)->nullable();
            $table->boolean('impose')->default(false);                  // RG-20
            $table->string('objectif_impose_code', 20)->nullable();
            $table->string('libelle', 500);
            $table->string('indicateur');
            $table->string('cible', 150);
            $table->date('echeance');
            $table->unsignedBigInteger('cree_par')->nullable();
            $table->unsignedBigInteger('modifie_par')->nullable();
            $table->timestamps();

            $table->unique(['fiche_id', 'code']);
        });

        // Journal d'audit non modifiable (RG-16).
        Schema::create('eval_historique', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fiche_id')->nullable()->index();
            $table->string('entite', 40);
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->string('champ', 60);
            $table->text('ancienne_valeur')->nullable();
            $table->text('nouvelle_valeur')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('motif')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eval_historique');
        Schema::dropIfExists('eval_objectifs');
        Schema::dropIfExists('eval_fiches');
    }
};
