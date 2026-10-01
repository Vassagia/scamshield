<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

/**
 * Insère la liste initiale des 11 catégories (DEC-050).
 * Idempotent : relancé plusieurs fois, il met à jour sans créer de doublon.
 */
class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['HAMECONNAGE', 'Hameçonnage (phishing)', 'Faux message de banque ou de La Poste demandant des identifiants.'],
            ['FAUX_COLIS', 'Faux colis ou livraison', 'Message annonçant un colis en attente et réclamant des frais.'],
            ['FAUX_SUPPORT', 'Faux support technique', 'Appel ou message d\'un faux technicien informatique.'],
            ['FAUSSE_AUTORITE', 'Faux policier ou fausse autorité', 'Appel d\'un faux policier, d\'une fausse administration ou d\'un faux employé de banque.'],
            ['FAUX_PROCHE', 'Faux proche en détresse', 'Message d\'une personne se faisant passer pour un proche ayant besoin d\'argent.'],
            ['INVESTISSEMENT', 'Investissement frauduleux', 'Placement, notamment en cryptomonnaie ou en bourse, promettant des gains rapides.'],
            ['PETITES_ANNONCES', 'Arnaque aux petites annonces', 'Faux acheteur ou faux vendeur sur un site d\'annonces.'],
            ['SENTIMENTALE', 'Arnaque sentimentale', 'Relation en ligne aboutissant à une demande d\'argent.'],
            ['FAUX_GAIN', 'Faux gain ou loterie', 'Annonce d\'un gain dont la remise exige le paiement de frais.'],
            ['EXTORSION', 'Chantage ou extorsion', 'Menace de diffuser des images ou des données personnelles.'],
            [Categorie::AUTRE, 'Autre', 'Tentative n\'entrant dans aucune autre catégorie.'],
        ];

        foreach ($categories as [$code, $libelle, $description]) {
            Categorie::updateOrCreate(
                ['code' => $code],
                ['libelle' => $libelle, 'description' => $description],
            );
        }
    }
}
