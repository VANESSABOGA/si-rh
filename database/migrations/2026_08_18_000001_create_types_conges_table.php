<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('types_conges', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // CP, MALADIE, MATERNITE, PATERNITE
            $table->string('libelle');
            $table->unsignedSmallInteger('nb_jours_par_an')->nullable(); // null = pas de solde annuel (ex: maladie)
            $table->boolean('justificatif_requis')->default(false);
            $table->boolean('decompte_jours_ouvres')->default(true); // true = exclut week-ends
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('types_conges');
    }
};
