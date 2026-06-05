<?php

// namespace Database\Seeders;
// database/seeders/RoleSeeder.php
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Création des rôles
        $admin   = Role::create(['name' => 'admin']);
        $rh      = Role::create(['name' => 'rh']);
        $employe = Role::create(['name' => 'employe']);

        // Création des permissions
        Permission::create(['name' => 'gerer-utilisateurs']);
        Permission::create(['name' => 'publier-actualites']);
        Permission::create(['name' => 'valider-conges']);
        Permission::create(['name' => 'gerer-documents']);
        Permission::create(['name' => 'voir-annuaire']);

        // Assignation des permissions aux rôles
        $admin->givePermissionTo(Permission::all());

        $rh->givePermissionTo([
            'publier-actualites',
            'valider-conges',
            'gerer-documents',
            'voir-annuaire',
        ]);

        $employe->givePermissionTo(['voir-annuaire']);
    }
}
