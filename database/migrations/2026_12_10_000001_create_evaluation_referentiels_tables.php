<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module Objectifs & Évaluation — lot 1 : référentiels administrables et campagnes.
 * Spécification : template DRT « Objectifs & Évaluation » du 01/12/2026 (onglets 1 et 6).
 *
 * Les référentiels sont la configuration « en cours ». À l'ouverture d'une campagne,
 * une copie figée en est enregistrée dans eval_campagnes.referentiel (RG-03).
 */
return new class extends Migration
{
    public function up(): void
    {
        // A. Paramètres généraux (P_NOTE_MIN, P_NOTE_MAX, P_SEUIL_ECART, P_NB_OBJ_MIN, P_NB_OBJ_MAX)
        Schema::create('eval_parametres', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('libelle');
            $table->decimal('valeur', 10, 4);
            $table->string('commentaire')->nullable();
            $table->timestamps();
        });

        // B. Dimensions
        Schema::create('eval_dimensions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('libelle');
            $table->text('definition')->nullable();
            $table->text('description')->nullable();
            $table->decimal('ponderation', 8, 6);           // 0–1
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // C. Sous-dimensions
        Schema::create('eval_sous_dimensions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->foreignId('dimension_id')->constrained('eval_dimensions')->cascadeOnDelete();
            $table->string('libelle');
            $table->text('description')->nullable();
            $table->decimal('poids', 8, 6);                 // poids dans la dimension, 0–1
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // D. Barème de notation
        Schema::create('eval_baremes', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('note')->unique();
            $table->string('libelle');
            $table->string('lecture')->nullable();
            $table->timestamps();
        });

        // E. Tranches de performance
        Schema::create('eval_tranches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->string('libelle');
            $table->decimal('borne_min', 10, 6);            // borne basse incluse, sur 100 (comparée avec tolérance)
            $table->string('equivalence')->nullable();      // ancienne échelle /12
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->timestamps();
        });

        // F. Axes / objectifs stratégiques de l'exercice
        Schema::create('eval_axes_strategiques', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->unsignedSmallInteger('exercice');
            $table->string('axe');
            $table->string('chantier');
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // H. Objectifs imposés d'office (RG-20)
        Schema::create('eval_objectifs_imposes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('sous_dimension_id')->constrained('eval_sous_dimensions');
            $table->foreignId('axe_strategique_id')->nullable()->constrained('eval_axes_strategiques')->nullOnDelete();
            $table->json('populations');                    // codes des catégories hiérarchiques concernées
            $table->text('libelle');
            $table->string('indicateur');
            $table->string('cible', 100);
            $table->string('echeance', 20)->default('31/12');   // jour/mois dans l'exercice
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // Campagnes
        Schema::create('eval_campagnes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('exercice');
            $table->string('libelle');
            $table->date('date_ouverture_objectifs');
            $table->date('date_cloture_objectifs');
            $table->date('date_ouverture_eval');
            $table->date('date_cloture_eval');
            $table->string('statut', 20)->default('PREPARATION');   // PREPARATION / OUVERTE / CLOTUREE
            $table->json('referentiel')->nullable();                // copie figée à l'ouverture (RG-03)
            $table->timestamp('ouverte_le')->nullable();
            $table->foreignId('ouverte_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cloturee_le')->nullable();
            $table->foreignId('cloturee_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['exercice', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eval_campagnes');
        Schema::dropIfExists('eval_objectifs_imposes');
        Schema::dropIfExists('eval_axes_strategiques');
        Schema::dropIfExists('eval_tranches');
        Schema::dropIfExists('eval_baremes');
        Schema::dropIfExists('eval_sous_dimensions');
        Schema::dropIfExists('eval_dimensions');
        Schema::dropIfExists('eval_parametres');
    }
};
