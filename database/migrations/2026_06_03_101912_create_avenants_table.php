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
        // Schema::create('avenants', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('avenants', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('contrat_id')
            //     ->constrained('contrats')
            //     ->cascadeOnDelete();

            $table->string('contrat_id')->nullable();

            $table->string('reference')->unique();

            $table->text('motif');

            $table->text('ancienne_valeur')->nullable();
            $table->text('nouvelle_valeur')->nullable();

            $table->date('date_effet');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avenants');
    }
};
