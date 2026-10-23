<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('types_demandes_rh', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Code technique stable, utilisé dans le code (ex: 'attestation_travail')
            $table->string('code', 60)->unique();

            $table->string('libelle', 150);
            $table->text('description')->nullable();

            // Service Laravel/table 'services' déjà existante dans le si-rh (cf. affectations)
            // $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();

             $table->unsignedBigInteger('service_id')->nullable();

            $table->boolean('necessite_validation')->default(false);

            // Délai de traitement en jours ouvrés, utilisé pour détecter les demandes "en retard"
            $table->unsignedSmallInteger('delai_traitement')->nullable();

            $table->boolean('actif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('types_demandes_rh');
    }
};
