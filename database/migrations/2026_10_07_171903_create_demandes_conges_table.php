<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_conges', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            // $table->foreignId('type_conge_id')->constrained('types_conges');

            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('type_conge_id')->nullable();

            $table->date('date_debut');
            $table->date('date_fin');
            $table->decimal('nb_jours', 5, 1); // calculé (jours ouvrés ou calendaires selon type)
            $table->text('motif')->nullable();
            $table->string('piece_jointe')->nullable(); // justificatif (arrêt maladie, etc.)

            // Workflow : en_attente_manager -> en_attente_rh -> validee | rejetee | annulee
            $table->string('statut')->default('en_attente_manager');

            // $table->foreignId('manager_id')->nullable()->constrained('agents')->nullOnDelete();

            $table->unsignedBigInteger('manager_id')->nullable();
            $table->timestamp('manager_valide_le')->nullable();
            $table->text('manager_commentaire')->nullable();

            // $table->foreignId('rh_id')->nullable()->constrained('agents')->nullOnDelete();
            $table->unsignedBigInteger('rh_id')->nullable();
            $table->timestamp('rh_valide_le')->nullable();
            $table->text('rh_commentaire')->nullable();

            $table->timestamps();

            $table->index(['agent_id', 'statut']);
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_conges');
    }
};
