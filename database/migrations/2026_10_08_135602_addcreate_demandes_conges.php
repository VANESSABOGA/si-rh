<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demandes_conges', function (Blueprint $table) {

            // 1. Identifiants
            if (!Schema::hasColumn('demandes_conges', 'uuid')) {
                $table->uuid('uuid')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('demandes_conges', 'reference')) {
                $table->string('reference')->nullable()->unique()->after('uuid');
            }

            // 2. Dépassement de solde
            if (!Schema::hasColumn('demandes_conges', 'depassement_solde')) {
                $table->boolean('depassement_solde')->default(false)->after('nb_jours');
            }
            if (!Schema::hasColumn('demandes_conges', 'solde_avant')) {
                $table->decimal('solde_avant', 5, 1)->nullable()->after('depassement_solde');
            }
            if (!Schema::hasColumn('demandes_conges', 'solde_apres')) {
                $table->decimal('solde_apres', 5, 1)->nullable()->after('solde_avant');
            }

            // 3. Rejet unifié (N+1 ou RH)
            if (!Schema::hasColumn('demandes_conges', 'rejete_par_id')) {
                $table->unsignedBigInteger('rejete_par_id')->nullable()->after('rh_commentaire');
            }
            if (!Schema::hasColumn('demandes_conges', 'rejete_le')) {
                $table->timestamp('rejete_le')->nullable()->after('rejete_par_id');
            }
            if (!Schema::hasColumn('demandes_conges', 'motif_rejet')) {
                $table->text('motif_rejet')->nullable()->after('rejete_le');
            }

            // 4. Annulation
            if (!Schema::hasColumn('demandes_conges', 'annule_le')) {
                $table->timestamp('annule_le')->nullable()->after('motif_rejet');
            }
            if (!Schema::hasColumn('demandes_conges', 'motif_annulation')) {
                $table->text('motif_annulation')->nullable()->after('annule_le');
            }

            // 5. SoftDeletes
            if (!Schema::hasColumn('demandes_conges', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // 6. Normalisation des statuts existants
        //    (anglais → français, au cas où il y aurait déjà des données)
        DB::table('demandes_conges')
            ->where('statut', 'en_attente_manager')
            ->update(['statut' => 'EN_ATTENTE_N1']);

        DB::table('demandes_conges')
            ->where('statut', 'en_attente_rh')
            ->update(['statut' => 'VALIDEE_N1']);

        DB::table('demandes_conges')
            ->where('statut', 'validee')
            ->update(['statut' => 'VALIDEE_RH']);

        DB::table('demandes_conges')
            ->where('statut', 'rejetee')
            ->update(['statut' => 'REJETEE_N1']); // valeur par défaut

        DB::table('demandes_conges')
            ->where('statut', 'annulee')
            ->update(['statut' => 'ANNULEE']);

        // 7. Changer la valeur par défaut du statut
        Schema::table('demandes_conges', function (Blueprint $table) {
            $table->string('statut')->default('EN_ATTENTE_N1')->change();
        });
    }

    public function down(): void
    {
        Schema::table('demandes_conges', function (Blueprint $table) {
            $table->dropColumn([
                'uuid', 'reference',
                'depassement_solde', 'solde_avant', 'solde_apres',
                'rejete_par_id', 'rejete_le', 'motif_rejet',
                'annule_le', 'motif_annulation',
                'deleted_at',
            ]);
        });
    }
};
