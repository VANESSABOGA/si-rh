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
        // Schema::create('agent_connexions', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('agent_connexions', function (Blueprint $table) {
            $table->id();

            // $table->foreignId('agent_id')
            //     ->constrained('agents')
            //     ->cascadeOnDelete();

            $table->string('agent_id')->nullable();

            // $table->foreignId('user_id')
            //     ->constrained('users')
            //     ->cascadeOnDelete();

                $table->string('user_id')->nullable();

            $table->dateTime('login_at');
            $table->dateTime('logout_at')->nullable();

            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->string('device')->nullable();
            $table->string('platform')->nullable();

            $table->string('statut', 50)->default('success');
            // success, failed, blocked

            $table->string('session_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_connexions');
    }
};
