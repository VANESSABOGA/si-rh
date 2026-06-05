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
        // Schema::create('habilitations', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('habilitations', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            $table->string('agent_id')->nullable();

            $table->string('numero_carte_professionnelle')->nullable();
            $table->date('expiration_carte')->nullable();

            $table->string('numero_permis_port_arme')->nullable();
            $table->date('expiration_permis')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilitations');
    }
};
