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
        // Schema::create('likes', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('likes', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            $table->string('agent_id');

            $table->string('module', 100);
            $table->unsignedBigInteger('element_id');

            $table->string('type', 10)->default('like');
            // like uniquement ou dislike si extension future

            $table->string('ip_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
