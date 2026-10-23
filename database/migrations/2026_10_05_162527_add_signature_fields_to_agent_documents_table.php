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
        Schema::table('documents', function (Blueprint $table) {

            // ============================================================
            // SIGNATURE ÉLECTRONIQUE
            // ============================================================
            $table->string('mention_signature', 50)->nullable()->after('statut');
            $table->timestamp('signe_le')->nullable()->after('mention_signature');

            $table->foreignId('signe_par')
                  ->nullable()
                  ->after('signe_le')
                  ->constrained('agents')
                  ->nullOnDelete();

            // ============================================================
            // INFORMATIONS DU SIGNATAIRE (dénormalisées pour archivage)
            // ============================================================
            $table->string('nom_signataire', 100)->nullable()->after('signe_par');
            $table->string('prenom_signataire', 150)->nullable()->after('nom_signataire');
            $table->string('matricule_signataire', 20)->nullable()->after('prenom_signataire');
            $table->string('email_signataire', 150)->nullable()->after('matricule_signataire');

            // ============================================================
            // TRAÇABILITÉ
            // ============================================================
            $table->string('ip_signature', 45)->nullable()->after('email_signataire');
            $table->text('user_agent_signature')->nullable()->after('ip_signature');

            // ============================================================
            // INTÉGRITÉ / VÉRIFICATION
            // ============================================================
            $table->string('empreinte_signature', 64)->nullable()->after('user_agent_signature');
            $table->string('code_verification', 10)->nullable()->after('empreinte_signature');

            // ============================================================
            // VERSION DU DOCUMENT
            // ============================================================
            $table->string('version_document', 20)->nullable()->default('1.0')->after('code_verification');

            // ============================================================
            // PDF SIGNÉ (chemin du fichier fusionné)
            // ============================================================
            $table->string('chemin_signe')->nullable()->after('fichier');

            // ============================================================
            // INDEX (pour recherche / vérification)
            // ============================================================
            $table->index('empreinte_signature');
            $table->index('signe_le');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Suppression des index
            $table->dropIndex(['empreinte_signature']);
            $table->dropIndex(['signe_le']);

            // Suppression de la clé étrangère
            $table->dropForeign(['signe_par']);

            // Suppression des colonnes
            $table->dropColumn([
                'mention_signature',
                'signe_le',
                'signe_par',
                'nom_signataire',
                'prenom_signataire',
                'matricule_signataire',
                'email_signataire',
                'ip_signature',
                'user_agent_signature',
                'empreinte_signature',
                'code_verification',
                'version_document',
                'chemin_signe',
            ]);
        });
    }
};
