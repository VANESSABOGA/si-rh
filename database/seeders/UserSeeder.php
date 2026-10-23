<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Liste des utilisateurs à créer.
     * Ajoute/retire des entrées selon les besoins.
     */
    protected array $users = [
        [
            'name'     => 'Admin SIRH',
            'email'    => 'admin@yakoafrica.com',
            'password' => 'password',
            'role'     => 'admin',
        ],
        [
            'name'     => 'RH Manager',
            'email'    => 'rh.manager@yakoafrica.com',
            'password' => 'password',
            'role'     => 'rh',
        ],
        [
            'name'     => 'Superviseur',
            'email'    => 'superviseur@yakoafrica.com',
            'password' => 'password',
            'role'     => 'superviseur',
        ],
        [
            'name'     => 'Manager N+1',
            'email'    => 'n1@yakoafrica.com',
            'password' => 'password',
            'role'     => 'n1',
        ],
        [
            'name'     => 'Agent',
            'email'    => 'agent@yakoafrica.com',
            'password' => 'password',
            'role'     => 'agent',
        ],
    ];

    public function run(): void
    {
        // S'assurer que les rôles existent avant de les attribuer
        $rolesNecessaires = collect($this->users)->pluck('role')->unique();

        foreach ($rolesNecessaires as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        foreach ($this->users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'password'          => Hash::make($data['password']),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }

        $this->command->info(count($this->users) . ' utilisateur(s) créé(s)/mis à jour.');
    }
}