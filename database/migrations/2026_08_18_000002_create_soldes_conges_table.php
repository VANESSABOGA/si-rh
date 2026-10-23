<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soldes_conges', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            // $table->foreignId('type_conge_id')->constrained('types_conges')->cascadeOnDelete();

            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('type_conge_id')->nullable();

            $table->unsignedSmallInteger('annee');
            $table->decimal('solde_initial', 5, 1)->default(0);   // attribué en début d'année
            $table->decimal('solde_utilise', 5, 1)->default(0);   // mis à jour à chaque validation RH
            $table->decimal('solde_reporte', 5, 1)->default(0);   // report éventuel de l'année précédente
            $table->timestamps();

            $table->unique(['agent_id', 'type_conge_id', 'annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soldes_conges');
    }
};
