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
        // Schema::create('agent_urgences', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('agent_urgences', function (Blueprint $table) {
            $table->id();

                // $table->foreignId('agent_id')
                //     ->constrained('agents')
                //     ->cascadeOnDelete();

            $table->string('agent_id')->nullable();
            $table->string('nom');
            $table->string('telephone');
            $table->string('lien_parente')->nullable();
            $table->text('adresse')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_urgences');
    }
};
