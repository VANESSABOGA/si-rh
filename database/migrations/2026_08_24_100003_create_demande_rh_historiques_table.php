<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_rh_historiques', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('demande_rh_id')->constrained('demandes_rh')->cascadeOnDelete();
            $table->unsignedBigInteger('demande_rh_id')->nullable();
            $table->string('ancien_statut', 30)->nullable();
            $table->string('nouveau_statut', 30);

            // Libellé court de l'action (ex: "Demande prise en charge", "Information complémentaire demandée")
            $table->string('action', 150);
            $table->text('commentaire')->nullable();

            // $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['demande_rh_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_rh_historiques');
    }
};
