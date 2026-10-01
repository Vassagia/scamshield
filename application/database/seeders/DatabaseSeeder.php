<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Remplit la base avec les données de référence du POC.
     * Le compte de test fourni par Laravel est retiré : les comptes
     * de démonstration restent À DÉCIDER (voir 07_Decisions.md).
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorieSeeder::class,
        ]);
    }
}
