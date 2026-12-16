<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Colonnes utilisées par le code mais créées par aucune migration
 * (ajoutées à la main sur la base de production).
 *
 * Sur la base existante : aucun changement (chaque colonne est testée).
 * Sur une installation neuve : les colonnes sont créées.
 * Exécutée avant 2026_10_20_105207, qui s'appuie sur agent_denonce_fonction.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes_rh', function (Blueprint $table) {
            if (! Schema::hasColumn('demandes_rh', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('declaration_conflits', function (Blueprint $table) {
            if (! Schema::hasColumn('declaration_conflits', 'agent_denonce_id')) {
                $table->unsignedBigInteger('agent_denonce_id')->nullable();
            }
            if (! Schema::hasColumn('declaration_conflits', 'agent_denonce_nom')) {
                $table->string('agent_denonce_nom')->nullable();
            }
            if (! Schema::hasColumn('declaration_conflits', 'agent_denonce_fonction')) {
                $table->string('agent_denonce_fonction')->nullable();
            }
        });

        Schema::table('campagnes', function (Blueprint $table) {
            if (! Schema::hasColumn('campagnes', 'annee')) {
                $table->unsignedSmallInteger('annee')->nullable();
            }
            if (! Schema::hasColumn('campagnes', 'message')) {
                $table->text('message')->nullable();
            }
            if (! Schema::hasColumn('campagnes', 'cree_par')) {
                $table->unsignedBigInteger('cree_par')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Volontairement vide : ces colonnes existent en production.
    }
};
