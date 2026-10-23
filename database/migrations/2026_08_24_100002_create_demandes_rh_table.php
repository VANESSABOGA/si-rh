<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_rh', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Référence métier lisible, ex: DRH-2026-000001 — générée en base via trait dédié
            $table->string('reference', 30)->unique();

            // $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            // $table->foreignId('type_demande_id')->constrained('types_demandes_rh');

            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('type_demande_id')->nullable();

            $table->string('objet', 200);
            $table->text('description')->nullable();

            // Champs spécifiques au type sélectionné (mois/année bulletin, destinataire courrier, etc.)
            // Stockés en JSON pour ne pas multiplier les colonnes rarement utilisées par tous les types.
            $table->json('donnees')->nullable();

            $table->string('statut', 30)->default('soumise')->index();
            $table->string('priorite', 20)->default('normale');

            $table->timestamp('date_demande')->useCurrent();
            $table->timestamp('date_prise_en_charge')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamp('date_cloture')->nullable();

            // Service/agent actuellement en charge du dossier (affectation automatique, section 10)
            // $table->foreignId('service_responsable_id')->nullable()->constrained('services')->nullOnDelete();
            // $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete();
            // $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedBigInteger('service_responsable_id')->nullable();
            $table->unsignedBigInteger('traite_par')->nullable();
            $table->unsignedBigInteger('valide_par')->nullable();

            $table->text('motif_rejet')->nullable();
            $table->text('commentaire_rh')->nullable();

            $table->timestamps();

            $table->index(['agent_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_rh');
    }
};
