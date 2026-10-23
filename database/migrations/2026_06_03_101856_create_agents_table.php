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
        // Schema::create('agents', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('agents', function (Blueprint $table) {
            $table->id();

            $table->uuid('uuid')->unique();

            $table->string('identifiant_agent')->unique();
            $table->string('matricule')->unique();

            $table->string('nom');
            $table->string('prenom');
            $table->string('sexe', 10)->nullable();

            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('nationalite')->nullable();
            $table->string('situation_familiale')->nullable();

            $table->string('photo')->nullable();
            $table->string('about_me')->nullable();

            $table->string('statut')->default('actif');
            // actif, inactif, suspendu, sorti

           


            $table->timestamps();
            $table->softDeletes();
        });

    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
