<?php

// namespace Database\Seeders;
// database/seeders/RoleSeeder.php
// use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Permission;
// use Spatie\Permission\Models\Role;

// class RoleSeeder extends Seeder
// {
//     public function run()
//     {
//         // Création des rôles
//         $admin   = Role::create(['name' => 'admin']);
//         $rh      = Role::create(['name' => 'rh']);
//         $employe = Role::create(['name' => 'employe']);

//         // Création des permissions
//         Permission::create(['name' => 'gerer-utilisateurs']);
//         Permission::create(['name' => 'publier-actualites']);
//         Permission::create(['name' => 'valider-conges']);
//         Permission::create(['name' => 'gerer-documents']);
//         Permission::create(['name' => 'voir-annuaire']);

//         // Assignation des permissions aux rôles
//         $admin->givePermissionTo(Permission::all());

//         $rh->givePermissionTo([
//             'publier-actualites',
//             'valider-conges',
//             'gerer-documents',
//             'voir-annuaire',
//         ]);

//         $employe->givePermissionTo(['voir-annuaire']);
//     }
// }

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Rôles définitifs de l'application.
     */
    protected array $roles = [
        'admin',
        'rh',
        'superviseur', // Directeur
        'manager', // Directeur
        'n1',          // N+1 / Manager direct
        'agent',
        'conformite',
    ];

    protected array $permissions = [
        'gerer-utilisateurs',
        'publier-actualites',
        'valider-conges',
        'gerer-documents',
        'voir-annuaire',
    ];

    public function run(): void
    {
        foreach ($this->permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        foreach ($this->roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        Role::findByName('admin')->givePermissionTo(Permission::all());

        Role::findByName('rh')->givePermissionTo([
            'publier-actualites',
            'valider-conges',
            'gerer-documents',
            'voir-annuaire',
        ]);

        Role::findByName('superviseur')->givePermissionTo([
            'valider-conges',
            'voir-annuaire',
        ]);

        Role::findByName('n1')->givePermissionTo([
            'valider-conges',
            'voir-annuaire',
        ]);

        Role::findByName('agent')->givePermissionTo([
            'voir-annuaire',
        ]);
    }
}
