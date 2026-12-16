<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module Objectifs & Évaluation — lot 3 : autoévaluation et évaluation N+1.
 * Spécification : template DRT du 01/12/2026, onglets 4, 6 et 7 (RG-07, RG-08, RG-16).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Une évaluation par objectif (EVALUATION_OBJECTIF). Les colonnes de calibration viendront au lot 5.
        Schema::create('eval_evaluations_objectifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objectif_id')->unique()->constrained('eval_objectifs')->cascadeOnDelete();
            $table->unsignedTinyInteger('note_auto')->nullable();
            $table->text('commentaire_auto')->nullable();
            $table->unsignedTinyInteger('note_n1')->nullable();
            $table->text('commentaire_n1')->nullable();
            $table->string('piece_jointe')->nullable();        // reporting DAICIC (objectif imposé)
            $table->string('piece_jointe_nom')->nullable();
            $table->timestamps();
        });

        Schema::table('eval_fiches', function (Blueprint $table) {
            $table->timestamp('autoeval_ouverte_le')->nullable()->after('validee_par');
            $table->timestamp('autoeval_soumise_le')->nullable()->after('autoeval_ouverte_le');
            $table->timestamp('eval_n1_soumise_le')->nullable()->after('autoeval_soumise_le');
            $table->unsignedBigInteger('eval_n1_par')->nullable()->after('eval_n1_soumise_le');   // user
            $table->date('date_evaluation')->nullable()->after('eval_n1_par');
            $table->text('plan_developpement')->nullable()->after('date_evaluation');
        });
    }

    public function down(): void
    {
        Schema::table('eval_fiches', function (Blueprint $table) {
            $table->dropColumn(['autoeval_ouverte_le', 'autoeval_soumise_le', 'eval_n1_soumise_le', 'eval_n1_par', 'date_evaluation', 'plan_developpement']);
        });
        Schema::dropIfExists('eval_evaluations_objectifs');
    }
};
