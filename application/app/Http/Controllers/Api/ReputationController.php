<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Element;
use App\Services\NormaliseurElement;
use App\Services\RdapClient;
use App\Services\SyntheseElement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Recherche publique d'un élément (F01, F02) : A01.
 */
class ReputationController extends Controller
{
    public function __construct(
        private NormaliseurElement $normaliseur,
        private SyntheseElement $synthese,
        private RdapClient $rdap,
    ) {}

    /**
     * A01 — GET /api/reputation?type=…&valeur=…
     * Accessible sans compte. Ne crée aucune donnée.
     */
    public function rechercher(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'type' => ['required', 'string', Rule::in(Element::TYPES)],
            'valeur' => ['required', 'string', 'max:2000'],
        ]);

        $valeur = $this->normaliseur->normaliserSaisie($donnees['type'], $donnees['valeur'], 'valeur');

        $resultat = $this->synthese->pour($donnees['type'], $valeur);

        // Donnée externe : la date de création du domaine, demandée au service RDAP.
        $resultat['domaine'] = $this->rdap->pourElement($donnees['type'], $valeur);

        return response()->json($resultat);
    }
}
