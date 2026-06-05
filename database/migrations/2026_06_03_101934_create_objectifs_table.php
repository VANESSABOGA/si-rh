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
        // Schema::create('objectifs', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('objectifs', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('evaluation_id')
            //     ->constrained('evaluations')
            //     ->cascadeOnDelete();

            $table->string('evaluation_id')->nullable();

            $table->string('libelle');

            $table->decimal('poids', 5, 2);
            $table->decimal('note', 5, 2)->nullable();

            $table->text('commentaire')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objectifs');
    }
};
