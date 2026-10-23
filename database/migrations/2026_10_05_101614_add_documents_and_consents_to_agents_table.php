<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {


            // $table->string('piece_identite_type', 255)->nullable()->after('statut');
            // $table->string('piece_identite_numero', 30)->nullable()->after('piece_identite_type');
                // ============================================================
            // DOCUMENTS SOCIAUX / FISCAUX
            // ============================================================
            $table->string('numero_cnps', 30)->nullable()->after('piece_identite_numero');
            $table->string('numero_contribuable', 30)->nullable()->after('numero_cnps');

            $table->string('banque', 50)->nullable()->after('numero_contribuable');
            $table->string('rib', 50)->nullable()->after('banque');

            // ============================================================
            // CONSENTEMENTS OBLIGATOIRES
            // ============================================================
            $table->boolean('accepte_cgu')->default(false)->after('rib');
            $table->boolean('accepte_notice')->default(false)->after('accepte_cgu');
            $table->boolean('signature_deontologie')->default(false)->after('accepte_notice');

            $table->timestamp('date_acceptation_cgu')->nullable()->after('signature_deontologie');
            $table->timestamp('date_acceptation_notice')->nullable()->after('date_acceptation_cgu');
            $table->timestamp('date_signature_deontologie')->nullable()->after('date_acceptation_notice');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn([
                'numero_cnps',
                'numero_contribuable',
                'rib',
                'accepte_cgu',
                'accepte_notice',
                'signature_deontologie',
                'date_acceptation_cgu',
                'date_acceptation_notice',
                'date_signature_deontologie',
            ]);
        });
    }
};
