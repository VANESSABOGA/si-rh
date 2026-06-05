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
        // Schema::create('agent_contacts', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });
        Schema::create('agent_contacts', function (Blueprint $table) {
            $table->id();

            $table->string('agent_id')->nullable();

            $table->string('telephone_pro')->nullable();
            $table->string('telephone_perso')->nullable();
            $table->string('whatsapp')->nullable();

            $table->string('email_pro')->nullable();
            $table->string('email_perso')->nullable();

            $table->text('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('commune')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_contacts');
    }
};
