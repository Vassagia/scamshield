<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Insère les deux rôles du POC (DEC-043).
 * Idempotent : relancé plusieurs fois, il met à jour sans créer de doublon.
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'code' => Role::MODERATEUR,
                'libelle' => 'Modérateur',
                'description' => 'Examine les signalements en attente et décide de leur validation ou de leur rejet, avec justification. Ne peut pas examiner ses propres signalements.',
            ],
            [
                'code' => Role::ADMINISTRATEUR,
                'libelle' => 'Administrateur',
                'description' => 'Accès administratif. Ne donne pas à lui seul le droit de modérer.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['code' => $role['code']],
                ['libelle' => $role['libelle'], 'description' => $role['description']],
            );
        }
    }
}
