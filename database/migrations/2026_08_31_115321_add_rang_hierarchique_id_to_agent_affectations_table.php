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
        // Schema::table('agent_affectations', function (Blueprint $table) {
        //     //
        // });
        Schema::table('agent_affectations', function (Blueprint $table) {
            
                 $table->unsignedBigInteger('rang_hierarchique_id')->nullable() ->after('poste_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agent_affectations', function (Blueprint $table) {
            //
        });
    }
};
