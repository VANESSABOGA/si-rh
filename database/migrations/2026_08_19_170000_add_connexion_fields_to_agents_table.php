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
       
        Schema::table('agents', function (Blueprint $table) {
            $table->string('email')->nullable()->after('photo');
            $table->timestamp('first_connexion')->nullable()->after('email');
            $table->timestamp('last_connexion')->nullable()->after('first_connexion');
            $table->boolean('verifier')->default(false)->after('last_connexion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            //
        });

        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'first_connexion',
                'last_connexion',
                'verifier',
            ]);
        });
    }
};
