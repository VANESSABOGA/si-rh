<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrieres', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Agent concerné
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('agent_id');

            /*
            |--------------------------------------------------------------------------
            | Type de carrière
            |--------------------------------------------------------------------------
            */
            $table->string('type_carriere', 100)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Situation administrative
            |--------------------------------------------------------------------------
            */
            $table->string('statut', 50);

            /*
            |--------------------------------------------------------------------------
            | Organisation
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('direction_id')->nullable();

            $table->unsignedBigInteger('departement_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Service
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('service_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Poste et rôle
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('poste_id')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Évolution
            |--------------------------------------------------------------------------
            */
            $table->date('date_effet');

            $table->string('motif', 100);

            $table->text('commentaire')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Dates
            |--------------------------------------------------------------------------
            */
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrieres');
    }
};
