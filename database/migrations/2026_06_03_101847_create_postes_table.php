<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('postes', function (Blueprint $table) {
    //         $table->id();
    //         $table->string('code')->unique();
    //         $table->string('libelle');
    //         $table->text('description')->nullable();
    //         $table->integer('niveau_hierarchique')->default(1);
    //         $table->string('statut')->default('actif');
    //         $table->timestamps();
    //     });
    // }

    // database/migrations/create_postes_table.php
    public function up()
    {
        Schema::create('postes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                          // Ex: "Comptable"
            $table->string('code')->unique();               // Ex: "COMPTA"
            $table->string('libelle');
            $table->string('categorie');                    // Ex: "Financier"
            $table->text('description')->nullable();
            // departement_id
            $table->string('departement_id')->nullable();
            $table->string('direction_id')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // Ajout de la clé étrangère dans users
        // Schema::table('users', function (Blueprint $table) {
        //     $table->foreignId('poste_id')->nullable()->constrained('postes');
        //     $table->string('departement')->nullable();
        //     $table->date('date_entree')->nullable();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postes');
    }
};
