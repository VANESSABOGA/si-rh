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
        // Schema::create('actualites', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('actualites', function (Blueprint $table) {
            $table->id();

            $table->string('titre');
            $table->string('slug')->unique();

            $table->longText('contenu');

            $table->string('image')->nullable();
            $table->string('fichier_joint')->nullable();

            $table->string('statut', 50)->default('draft');
            // draft, pending, published, archived

            $table->string('visibilite', 50)->default('all');
            // all, direction, departement, service, groupe, agents

            // $table->foreignId('auteur_id')
            //     ->constrained('users')
            //     ->cascadeOnDelete();

            $table->string('auteur_id')->nullable();

            // $table->foreignId('validateur_id')
            //     ->nullable()
            //     ->constrained('users')
            //     ->nullOnDelete();

            $table->string('validateur_id')->nullable();

            $table->dateTime('date_publication')->nullable();
            $table->dateTime('date_validation')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actualites');
    }
};
