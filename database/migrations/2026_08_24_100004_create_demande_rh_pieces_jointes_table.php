<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_rh_pieces_jointes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // $table->foreignId('demande_rh_id')->constrained('demandes_rh')->cascadeOnDelete();
            $table->unsignedBigInteger('demande_rh_id');
            $table->string('nom_original', 255);
            // Nom aléatoire sur le disque, jamais exposé tel quel dans les URLs
            $table->string('nom_stockage', 255);
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('taille'); // en octets
            $table->string('chemin', 500); // chemin relatif sur le disque privé

            // true = déposée par le collaborateur (justificatif), false = mise à disposition par le RH (document final)
            $table->boolean('depose_par_collaborateur')->default(true);

            // $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('uploaded_by')->nullable();

            $table->timestamps();

            $table->index('demande_rh_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_rh_pieces_jointes');
    }
};
