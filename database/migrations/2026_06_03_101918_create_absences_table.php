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
        // Schema::create('absences', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('absences', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            $table->string('agent_id')->nullable();

            // $table->foreignId('type_absence_id')
            //     ->constrained('types_absences');

            $table->string('type_absence_id')->nullable();

            $table->date('date_debut');
            $table->date('date_fin');

            $table->text('motif')->nullable();

            $table->string('statut')->default('en_attente');
            // en_attente, valide, rejete

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
