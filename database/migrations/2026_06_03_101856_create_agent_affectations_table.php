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
        // Schema::create('agent_affectations', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });
        Schema::create('agent_affectations', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            // $table->foreignId('direction_id')
            //     ->nullable()
            //     ->constrained('directions');

            // $table->foreignId('departement_id')
            //     ->nullable()
            //     ->constrained('departements');

            // $table->foreignId('service_id')
            //     ->nullable()
            //     ->constrained('services');

            // $table->foreignId('poste_id')
            //     ->nullable()
            //     ->constrained('postes');

            // $table->foreignId('superieur_id')
            //     ->nullable()
            //     ->constrained('agents');

            $table->string('agent_id')->nullable();
            $table->string('direction_id')->nullable();
            $table->string('departement_id')->nullable();
            $table->string('service_id')->nullable();
            $table->string('poste_id')->nullable();
            $table->string('superieur_id')->nullable();
           
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();

            $table->string('statut')->default('actif');
            // actif, historique, suspendu

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_affectations');
    }
};
