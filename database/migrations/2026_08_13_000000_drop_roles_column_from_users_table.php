<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La colonne `roles` (ENUM) sur `users` entre en conflit avec la
     * relation `roles()` fournie par Spatie\Permission\Traits\HasRoles :
     * Eloquent priorise l'attribut de colonne sur la relation, ce qui
     * casse syncRoles()/assignRole() ("map() on string"). Les rôles
     * sont désormais gérés exclusivement via les tables Spatie
     * (model_has_roles, roles, permissions).
     */
    public function up(): void
    {
        if (Schema::hasColumn('users', 'roles')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('roles');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('roles', ['admin', 'rh', 'manager', 'agent', 'default'])
                ->default('agent')
                ->after('email');
        });
    }
};
