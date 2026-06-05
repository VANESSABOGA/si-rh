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
        // Schema::create('contrats', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('contrats', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            $table->string('agent_id')->nullable();
            $table->string('reference')->unique();

            $table->string('type_contrat');
            // CDI, CDD, Stage, Consultant

            $table->date('date_debut');
            $table->date('date_fin')->nullable();

            $table->decimal('salaire_base', 12, 2)->nullable();

            $table->string('statut')->default('actif');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
